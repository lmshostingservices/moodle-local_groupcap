<?php
/**
 * Group Membership Limit - Event observers
 *
 * @package    local_groupcap
 * @copyright  2026 AI Grader
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_groupcap;

defined('MOODLE_INTERNAL') || die();

class observer {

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
        }
    }

    /**
     * When a group is created, save maxmembers from POST if present.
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
