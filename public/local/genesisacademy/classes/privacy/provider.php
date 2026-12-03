<?php
// GNU GPL v3 or later.
namespace local_genesisacademy\privacy;

class provider implements \core_privacy\local\metadata\null_provider {
    public static function get_reason(): string {
        return 'privacy:metadata';
    }
}
