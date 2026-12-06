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
 * Group Membership Limit - Language strings
 *
 * @package    local_groupcap
 * @copyright  2026 AI Grader
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['apicredentials'] = 'API Credentials';
$string['apicredentials_desc'] = 'Enter your AI Grader credentials to enable plugin unlock verification. These credentials are available from your AI Grader dashboard at lms-labs.com.';
$string['apikey'] = 'API Key';
$string['apikey_desc'] = 'Your API Key from the AI Grader dashboard.';
$string['centralconfig_fallback'] = '(Fallback - Central Config takes priority if installed)';
$string['groupfull'] = 'This group is full. Maximum allowed members: {$a}.';
$string['groupfullnotadded'] = '{$a->user} was not added to {$a->group} because the group is full (maximum {$a->max} members).';
$string['maxmembers'] = 'Maximum members (0 = unlimited)';
$string['maxmembers_help'] = 'Set the maximum number of students allowed in this group.';
$string['plugin_locked'] = 'Plugin Locked';
$string['plugin_unlocked'] = 'Plugin Active';
$string['pluginname'] = 'Group Membership Limit';
$string['privacy:metadata'] = 'The Group Membership Limit plugin does not store any personal data.';

$string['siteid'] = 'Site ID';
$string['siteid_desc'] = 'Your unique Site ID from the AI Grader dashboard.';
$string['unlock_required'] = 'This plugin requires 1000 AI credits to unlock. Please visit your AI Grader dashboard at lms-labs.com to unlock this plugin.';
