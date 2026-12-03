<?php
// GNU GPL v3 or later.
defined('MOODLE_INTERNAL') || die();

$functions = [
    'local_genesisacademy_get_activities' => [
        'classname' => 'local_genesisacademy\\external\\get_activities',
        'description' => 'List visible learning activities for an enrolled student.',
        'type' => 'read',
        'capabilities' => 'local/genesisacademy:readcourse',
    ],
];
$services = [
    'GENESIS Academy Student' => [
        'functions' => ['local_genesisacademy_get_activities'],
        'restrictedusers' => 1,
        'enabled' => 0,
        'shortname' => 'genesisacademy_student',
    ],
];
