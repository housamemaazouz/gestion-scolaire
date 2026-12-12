<?php

namespace Tests\Feature;

use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GradeTest extends TestCase
{
    use RefreshDatabase;

    public function test_marks_are_saved_for_each_student(): void
    {
        $admin = User::factory()->admin()->create();
        $class = SchoolClass::factory()->create();
        $subject = Subject::factory()->create(['class_id' => $class->id]);
        $studentA = Student::factory()->create(['class_id' => $class->id]);
        $studentB = Student::factory()->create(['class_id' => $class->id]);

        $this->actingAs($admin)->post('/grades', [
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'term' => 1,
            'marks' => [
                $studentA->id => 15.5,
                $studentB->id => 9,
            ],
        ])->assertRedirect();

        $this->assertSame(2, Grade::count());
        $this->assertEquals(15.5, (float) Grade::where('student_id', $studentA->id)->first()->mark);
    }

    public function test_student_average_is_weighted_by_coefficient(): void
    {
        $student = Student::factory()->create();
        $class = $student->schoolClass;

        $arabic = Subject::factory()->create(['class_id' => $class->id, 'name' => 'العربية', 'coefficient' => 3]);
        $math = Subject::factory()->create(['class_id' => $class->id, 'name' => 'الرياضيات', 'coefficient' => 1]);

        Grade::factory()->create(['student_id' => $student->id, 'subject_id' => $arabic->id, 'term' => 1, 'mark' => 16]);
        Grade::factory()->create(['student_id' => $student->id, 'subject_id' => $math->id, 'term' => 1, 'mark' => 8]);

        $this->assertEquals(14.0, $student->averageForTerm(1));
    }

    public function test_student_without_marks_has_no_average(): void
    {
        $student = Student::factory()->create();

        $this->assertNull($student->averageForTerm(1));
    }

    public function test_mark_above_twenty_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        $class = SchoolClass::factory()->create();
        $subject = Subject::factory()->create(['class_id' => $class->id]);
        $student = Student::factory()->create(['class_id' => $class->id]);

        $this->actingAs($admin)->post('/grades', [
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'term' => 1,
            'marks' => [$student->id => 25],
        ])->assertSessionHasErrors('marks.'.$student->id);

        $this->assertSame(0, Grade::count());
    }

    public function test_teacher_cannot_grade_another_class(): void
    {
        $teacher = User::factory()->create();
        $class = SchoolClass::factory()->create();
        $subject = Subject::factory()->create(['class_id' => $class->id]);
        $student = Student::factory()->create(['class_id' => $class->id]);

        $this->actingAs($teacher)->post('/grades', [
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'term' => 1,
            'marks' => [$student->id => 12],
        ])->assertForbidden();

        $this->assertSame(0, Grade::count());
    }
}
