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
 * local_groupcap file.
 *
 * @package    local_groupcap
 * @copyright  2026 LMS-Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_groupcap;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/externallib.php');

/**
 * External.
 *
 * @package    local_groupcap
 * @copyright  2026 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class external extends \external_api {
    /**
     * Get max members parameters.
     */
    public static function get_max_members_parameters() {
        return new \external_function_parameters([
            'groupid' => new \external_value(PARAM_INT, 'Group ID'),
        ]);
    }

    /**
     * Get max members.
     *
     * @param mixed $groupid
     */
    public static function get_max_members($groupid) {
        global $DB;

        $params = self::validate_parameters(self::get_max_members_parameters(), ['groupid' => $groupid]);
        $groupid = $params['groupid'];

        $group = $DB->get_record('groups', ['id' => $groupid], 'id, courseid', MUST_EXIST);
        $context = \context_course::instance($group->courseid);
        self::validate_context($context);
        require_capability('moodle/course:managegroups', $context);

        $record = $DB->get_record('local_groupcap', ['groupid' => $groupid], 'maxmembers', IGNORE_MISSING);

        return ['maxmembers' => $record ? (int)$record->maxmembers : 0];
    }

    /**
     * Get max members returns.
     */
    public static function get_max_members_returns() {
        return new \external_single_structure([
            'maxmembers' => new \external_value(PARAM_INT, 'Maximum members'),
        ]);
    }

    /**
     * Set max members parameters.
     */
    public static function set_max_members_parameters() {
        return new \external_function_parameters([
            'groupid' => new \external_value(PARAM_INT, 'Group ID'),
            'maxmembers' => new \external_value(PARAM_INT, 'Maximum members (0 = unlimited)'),
        ]);
    }

    /**
     * Set max members.
     *
     * @param mixed $groupid
     * @param mixed $maxmembers
     */
    public static function set_max_members($groupid, $maxmembers) {
        global $DB;

        $params = self::validate_parameters(self::set_max_members_parameters(), [
            'groupid' => $groupid,
            'maxmembers' => $maxmembers,
        ]);
        $groupid = $params['groupid'];
        $maxmembers = $params['maxmembers'];

        $group = $DB->get_record('groups', ['id' => $groupid], 'id, courseid', MUST_EXIST);
        $context = \context_course::instance($group->courseid);
        self::validate_context($context);
        require_capability('moodle/course:managegroups', $context);

        $record = (object)[
            'groupid' => $groupid,
            'maxmembers' => $maxmembers,
            'timemodified' => time(),
        ];

        $existing = $DB->get_record('local_groupcap', ['groupid' => $groupid]);
        if ($existing) {
            $record->id = $existing->id;
            $DB->update_record('local_groupcap', $record);
        } else {
            $DB->insert_record('local_groupcap', $record);
        }

        return ['success' => true];
    }

    /**
     * Set max members returns.
     */
    public static function set_max_members_returns() {
        return new \external_single_structure([
            'success' => new \external_value(PARAM_BOOL, 'Whether save succeeded'),
        ]);
    }
}
