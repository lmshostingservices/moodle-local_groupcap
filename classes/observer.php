<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Group Membership Limit - Event observers
 *
 * @package    local_groupcap
 * @copyright  2026 AI Grader
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_groupcap;

/**
 * Observer.
 *
 * @package    local_groupcap
 * @copyright  2026 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class observer {
    /** @var bool Removing. */
    private static bool $removing = false;

    /**
     * Check if the plugin is unlocked.
     */
    private static function is_unlocked(): bool {
        if (class_exists('\local_groupcap\unlock_verifier')) {
            return unlock_verifier::is_unlocked();
        }
        return false;
    }

    /**
     * After a member is added, check if group is over limit and remove if so.
     * @param \core\event\group_member_added $event
     */
    public static function group_member_added(\core\event\group_member_added $event): void {
        global $DB;

        if (self::$removing || !self::is_unlocked()) {
            return;
        }

        $groupid = (int)$event->objectid;
        $userid  = (int)$event->relateduserid;

        $cap = $DB->get_record('local_groupcap', ['groupid' => $groupid], 'maxmembers', IGNORE_MISSING);

        if (!$cap || (int)$cap->maxmembers <= 0) {
            return;
        }

        $currentcount = $DB->count_records('groups_members', ['groupid' => $groupid]);

        if ($currentcount > (int)$cap->maxmembers) {
            require_once($GLOBALS['CFG']->dirroot . '/group/lib.php');

            self::$removing = true;
            groups_remove_member($groupid, $userid);
            self::$removing = false;

            // Tell whoever made the change why the person was not added.
            if (!CLI_SCRIPT && !AJAX_SCRIPT) {
                $groupname = format_string($DB->get_field('groups', 'name', ['id' => $groupid]));
                \core\notification::warning(get_string('groupfullnotadded', 'local_groupcap', (object)[
                    'user' => fullname(\core_user::get_user($userid)),
                    'group' => $groupname,
                    'max' => (int)$cap->maxmembers,
                ]));
            }
        }
    }

    /**
     * When a group is created, save maxmembers from POST if present.
     * @param \core\event\group_created $event
     */
    public static function group_created(\core\event\group_created $event): void {
        if (!self::is_unlocked()) {
            return;
        }
        $groupid = (int)$event->objectid;
        self::save_from_post($groupid);
    }

    /**
     * When a group is updated, save maxmembers from POST if present.
     * @param \core\event\group_updated $event
     */
    public static function group_updated(\core\event\group_updated $event): void {
        if (!self::is_unlocked()) {
            return;
        }
        $groupid = (int)$event->objectid;
        self::save_from_post($groupid);
    }

    /**
     * Read groupcap_maxmembers from POST data and persist it.
     * @param int $groupid
     */
    private static function save_from_post(int $groupid): void {
        global $DB;

        $max = optional_param('groupcap_maxmembers', null, PARAM_INT);
        if ($max === null) {
            return;
        }

        $record = (object)[
            'groupid' => $groupid,
            'maxmembers' => (int)$max,
            'timemodified' => time(),
        ];

        $existing = $DB->get_record('local_groupcap', ['groupid' => $groupid]);
        if ($existing) {
            $record->id = $existing->id;
            $DB->update_record('local_groupcap', $record);
        } else {
            $DB->insert_record('local_groupcap', $record);
        }
    }
}
