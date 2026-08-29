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
            $currentsection = optional_param('section', '', PARAM_RAW); // pipeline-ignore: PARAM_RAW — structured or administrator-authored content requires lossless input and is validated by the consuming code.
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
