<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_can_save_attendance_for_own_class(): void
    {
        $teacher = User::factory()->create();
        $class = SchoolClass::factory()->create(['teacher_id' => $teacher->id]);
        $present = Student::factory()->create(['class_id' => $class->id]);
        $absent = Student::factory()->create(['class_id' => $class->id]);
        $date = Carbon::today()->toDateString();

        $this->actingAs($teacher)->post('/attendances', [
            'class_id' => $class->id,
            'date' => $date,
            'statuses' => [
                $present->id => 'present',
                $absent->id => 'excused',
            ],
            'reasons' => [
                $absent->id => 'موعد طبي',
            ],
        ])->assertRedirect();

        $this->assertSame('present', Attendance::where('student_id', $present->id)->first()->status);
        $this->assertSame('excused', Attendance::where('student_id', $absent->id)->first()->status);
        $this->assertSame('موعد طبي', Attendance::where('student_id', $absent->id)->first()->reason);
    }

    public function test_saving_twice_updates_the_same_row(): void
    {
        $admin = User::factory()->admin()->create();
        $class = SchoolClass::factory()->create();
        $student = Student::factory()->create(['class_id' => $class->id]);
        $date = Carbon::today()->toDateString();

        $payload = [
            'class_id' => $class->id,
            'date' => $date,
            'statuses' => [$student->id => 'present'],
        ];

        $this->actingAs($admin)->post('/attendances', $payload);
        $this->actingAs($admin)->post('/attendances', [
            'class_id' => $class->id,
            'date' => $date,
            'statuses' => [$student->id => 'absent'],
        ]);

        $this->assertSame(1, Attendance::count());
        $this->assertSame('absent', Attendance::first()->status);
    }

    public function test_teacher_cannot_save_attendance_for_another_class(): void
    {
        $teacher = User::factory()->create();
        $class = SchoolClass::factory()->create();
        $student = Student::factory()->create(['class_id' => $class->id]);

        $this->actingAs($teacher)->post('/attendances', [
            'class_id' => $class->id,
            'date' => Carbon::today()->toDateString(),
            'statuses' => [$student->id => 'present'],
        ])->assertForbidden();

        $this->assertSame(0, Attendance::count());
    }

    public function test_attendance_page_lists_class_students(): void
    {
        $admin = User::factory()->admin()->create();
        $class = SchoolClass::factory()->create();
        Student::factory()->create(['class_id' => $class->id, 'name' => 'أيوب الإدريسي']);

        $this->actingAs($admin)
            ->get('/attendances/mark?class='.$class->id)
            ->assertOk()
            ->assertSee('أيوب الإدريسي')
            ->assertSee('حاضر');
    }
}
