<?php
// GNU GPL v3 or later.
namespace local_genesisacademy\external;

/**
 * Student activity visibility and enrollment boundary.
 *
 * @covers \local_genesisacademy\external\get_activities
 */
final class get_activities_test extends \advanced_testcase {
    public function test_visible_activities_only(): void {
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $student = $generator->create_user();
        $generator->enrol_user($student->id, $course->id, 'student');
        $visible = $generator->create_module('page', ['course' => $course->id]);
        $hidden = $generator->create_module('page', ['course' => $course->id, 'visible' => 0]);
        $this->setUser($student);
        $ids = array_column(get_activities::execute($course->id), 'cmid');
        $this->assertContains((int)$visible->cmid, $ids);
        $this->assertNotContains((int)$hidden->cmid, $ids);
    }

    public function test_unenrolled_student_denied(): void {
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $student = $generator->create_user();
        $this->setUser($student);
        $this->expectException(\moodle_exception::class);
        get_activities::execute($course->id);
    }
}
