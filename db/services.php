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
 * @license    http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$functions = [
    'local_groupcap_get_max_members' => [
        'classname'   => 'local_groupcap\external',
        'methodname'  => 'get_max_members',
        'description' => 'Get the maximum members setting for a group',
        'type'        => 'read',
        'ajax'        => true,
        'capabilities' => 'moodle/course:managegroups',
    ],
    'local_groupcap_set_max_members' => [
        'classname'   => 'local_groupcap\external',
        'methodname'  => 'set_max_members',
        'description' => 'Set the maximum members for a group',
        'type'        => 'write',
        'ajax'        => true,
        'capabilities' => 'moodle/course:managegroups',
    ],
];
