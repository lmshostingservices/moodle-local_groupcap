<?php
namespace local_groupcap;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/externallib.php');

class external extends \external_api {

    public static function get_max_members_parameters() {
        return new \external_function_parameters([
            'groupid' => new \external_value(PARAM_INT, 'Group ID'),
        ]);
    }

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

    public static function get_max_members_returns() {
        return new \external_single_structure([
            'maxmembers' => new \external_value(PARAM_INT, 'Maximum members'),
        ]);
    }

    public static function set_max_members_parameters() {
        return new \external_function_parameters([
            'groupid' => new \external_value(PARAM_INT, 'Group ID'),
            'maxmembers' => new \external_value(PARAM_INT, 'Maximum members (0 = unlimited)'),
        ]);
    }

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

    public static function set_max_members_returns() {
        return new \external_single_structure([
            'success' => new \external_value(PARAM_BOOL, 'Whether save succeeded'),
        ]);
    }
}
