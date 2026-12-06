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
 * Group Membership Limit - Library functions
 *
 * @package    local_groupcap
 * @copyright  2026 AI Grader
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Check if the plugin is unlocked via credit verification.
 *
 * @return bool
 */
function local_groupcap_is_unlocked(): bool {
    if (class_exists('\local_groupcap\unlock_verifier')) {
        return \local_groupcap\unlock_verifier::is_unlocked();
    }
    return false;
}

/**
 * Shared implementation: inject JS on the group edit page.
 *
 * Called by both the legacy lib.php callback (Moodle < 4.3) and the modern
 * hook listener (Moodle 4.3+) so the logic lives in one place.
 */
function local_groupcap_inject_groupform() {
    global $PAGE;

    if (!local_groupcap_is_unlocked()) {
        return;
    }

    $pagepath = $PAGE->url ? $PAGE->url->get_path() : '';
    if (strpos($pagepath, '/group/group.php') === false) {
        return;
    }

    $groupid = optional_param('id', 0, PARAM_INT);

    $PAGE->requires->js_call_amd('local_groupcap/groupform', 'init', [$groupid]);
}

/**
 * Legacy before_footer callback — kept for Moodle < 4.3 compatibility.
 *
 * On Moodle 4.3+ the modern hook system (db/hooks.php → classes/hook/listener.php)
 * handles this instead. The class_exists guard prevents double-execution and
 * silences the Moodle 4.3 deprecation warning.
 *
 * @deprecated Since Moodle 4.3 — use the hook system registered in db/hooks.php.
 */
function local_groupcap_before_footer() {
    // Moodle 4.3+ hook system takes over — skip to avoid double-execution.
    if (class_exists('\core\hook\output\before_footer_html_generation')) {
        return;
    }
    local_groupcap_inject_groupform();
}

/**
 * BLOCK self-enrol with group key if full.
 * Only enforces if the plugin is unlocked.
 * @param \stdClass $instance
 * @param int $userid
 */
function local_groupcap_pre_user_enrolment(\stdClass $instance, int $userid): void {
    global $DB;

    if (!local_groupcap_is_unlocked()) {
        return;
    }

    if (empty($instance->customint5)) {
        return;
    }

    $groupid = (int)$instance->customint5;

    $cap = $DB->get_record('local_groupcap', ['groupid' => $groupid], 'maxmembers', IGNORE_MISSING);

    if (!$cap || (int)$cap->maxmembers <= 0) {
        return;
    }

    $count = $DB->count_records('groups_members', ['groupid' => $groupid]);

    if ($count >= (int)$cap->maxmembers) {
        throw new moodle_exception('groupfull', 'local_groupcap', '', $cap->maxmembers);
    }
}
