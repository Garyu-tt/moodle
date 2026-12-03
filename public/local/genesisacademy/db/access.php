<?php
// GNU GPL v3 or later.
defined('MOODLE_INTERNAL') || die();

$capabilities = [
    'local/genesisacademy:readcourse' => [
        'captype' => 'read',
        'contextlevel' => CONTEXT_COURSE,
        'archetypes' => ['student' => CAP_ALLOW],
    ],
];
