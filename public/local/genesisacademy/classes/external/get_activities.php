<?php
// GNU GPL v3 or later.
namespace local_genesisacademy\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_multiple_structure;
use core_external\external_single_structure;
use core_external\external_value;

class get_activities extends external_api {
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'courseid' => new external_value(PARAM_INT, 'Enrolled course ID'),
        ]);
    }

    public static function execute(int $courseid): array {
        global $USER;
        $params = self::validate_parameters(self::execute_parameters(), ['courseid' => $courseid]);
        $context = \context_course::instance($params['courseid']);
        self::validate_context($context);
        require_capability('local/genesisacademy:readcourse', $context);
        if (!is_enrolled($context, $USER, '', true)) {
            throw new \moodle_exception('notenrolled', 'local_genesisacademy');
        }

        $activities = [];
        foreach (get_fast_modinfo($params['courseid'], $USER->id)->get_cms() as $cm) {
            if (!$cm->uservisible || !$cm->visibleoncoursepage) {
                continue;
            }
            $activities[] = [
                'cmid' => $cm->id,
                'type' => $cm->modname,
                'name' => format_string($cm->name, true, ['context' => $cm->context]),
            ];
        }
        return $activities;
    }

    public static function execute_returns(): external_multiple_structure {
        return new external_multiple_structure(new external_single_structure([
            'cmid' => new external_value(PARAM_INT, 'Course module ID'),
            'type' => new external_value(PARAM_ALPHANUMEXT, 'Activity type'),
            'name' => new external_value(PARAM_RAW, 'Display name'),
        ]));
    }
}
