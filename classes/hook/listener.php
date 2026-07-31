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

namespace local_groupcap\hook;

/**
 * Hook listener for local_groupcap.
 *
 * Replaces the deprecated local_groupcap_before_footer() lib.php callback
 * with the modern Moodle hook system (Moodle 4.3+).
 *
 * @package   local_groupcap
 * @copyright 2026 AI Grader
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class listener {

    /**
     * Injects the group membership limit JS on the group edit page.
     *
     * Called by core\hook\output\before_footer_html_generation — the modern
     * replacement for the deprecated before_footer lib.php callback.
     *
     * @param \core\hook\output\before_footer_html_generation $hook
     */
    public static function before_footer(\core\hook\output\before_footer_html_generation $hook): void {
        local_groupcap_inject_groupform();
    }
}
