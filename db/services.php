<?php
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
