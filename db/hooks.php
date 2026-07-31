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
 * Hook callbacks for local_groupcap.
 *
 * Registers the modern Moodle 4.3+ hook listener that replaces the deprecated
 * local_groupcap_before_footer() lib.php callback. Both coexist safely:
 * on Moodle < 4.3 only the lib.php callback fires; on Moodle 4.3+ the hook
 * fires and the lib.php callback returns immediately via class_exists guard.
 *
 * @package   local_groupcap
 * @copyright 2026 AI Grader
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$callbacks = [
    [
        'hook'     => \core\hook\output\before_footer_html_generation::class,
        'callback' => [\local_groupcap\hook\listener::class, 'before_footer'],
        'priority' => 500,
    ],
];
