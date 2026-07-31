<?php
defined('MOODLE_INTERNAL') || die();

$observers = [
    [
        'eventname'   => '\core\event\group_member_added',
        'callback'    => '\local_groupcap\observer::group_member_added',
        'priority'    => 9999,
    ],
    [
        'eventname'   => '\core\event\group_created',
        'callback'    => '\local_groupcap\observer::group_created',
    ],
    [
        'eventname'   => '\core\event\group_updated',
        'callback'    => '\local_groupcap\observer::group_updated',
    ],
];
