# GENESIS Academy Moodle plugin R01 (alpha)

Experimental read-only student API for Moodle 6.0dev. Do not deploy to production.
Install under public/local/genesisacademy. Admin must explicitly enable web services,
enable the restricted GENESIS Academy Student service, authorize the student account,
and issue a scoped token. Never expose a teacher or administrator token to a brain.
Use one account per brain and active enrollment in each permitted course.

API: local_genesisacademy_get_activities(courseid). Returns visible activity IDs,
types and display names for the current enrolled student. No arbitrary user ID,
hidden activities, grading keys, or brain state. Actual lessons and submissions
will use supported Moodle activity APIs, with independent assessment and checkpoint
integration in a separate bridge. Tokens and student records must not enter Git.

No production deployment or real Moodle integration test has been performed.
This alpha is based on the owner's existing development branch. Port to a supported
stable branch and verify Moodle requirements before deployment.

License: GNU GPL v3 or later.
