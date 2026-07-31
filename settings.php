<?php
/**
 * Group Membership Limit - Admin settings
 *
 * @package    local_groupcap
 * @copyright  2026 AI Grader
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {

    $islocked = false;
    if (class_exists('\local_groupcap\unlock_verifier')) {
        if (!\local_groupcap\unlock_verifier::is_unlocked()) {
            $islocked = true;
            $currentsection = optional_param('section', '', PARAM_RAW);
            if ($currentsection === 'local_groupcap') {
                \core\notification::warning(get_string('unlock_required', 'local_groupcap'));
            }
        }
    }

    $settings = new admin_settingpage(
        'local_groupcap',
        get_string('pluginname', 'local_groupcap')
    );

    $centralconfiginstalled = file_exists($CFG->dirroot . '/local/aiconfig/version.php');

    $settings->add(new admin_setting_heading(
        'local_groupcap/apicredentials',
        get_string('apicredentials', 'local_groupcap'),
        get_string('apicredentials_desc', 'local_groupcap')
    ));

    $settings->add(new admin_setting_configtext(
        'local_groupcap/siteid',
        get_string('siteid', 'local_groupcap'),
        get_string('siteid_desc', 'local_groupcap') . ($centralconfiginstalled ? ' ' . get_string('centralconfig_fallback', 'local_groupcap') : ''),
        '',
        PARAM_TEXT
    ));

    $settings->add(new admin_setting_configpasswordunmask(
        'local_groupcap/apikey',
        get_string('apikey', 'local_groupcap'),
        get_string('apikey_desc', 'local_groupcap') . ($centralconfiginstalled ? ' ' . get_string('centralconfig_fallback', 'local_groupcap') : ''),
        ''
    ));

    $ADMIN->add('localplugins', $settings);
}
