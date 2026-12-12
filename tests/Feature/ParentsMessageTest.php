<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use App\Support\AttendanceMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ParentsMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_message_contains_counts_and_absent_students(): void
    {
        $class = SchoolClass::factory()->create(['name' => 'القسم أ', 'level' => 'الأولى ابتدائي']);
        $present = Student::factory()->create(['class_id' => $class->id, 'name' => 'ياسين العلوي']);
        $absent = Student::factory()->create(['class_id' => $class->id, 'name' => 'سارة بناني']);
        $excused = Student::factory()->create(['class_id' => $class->id, 'name' => 'أنس الكتاني']);
        $date = Carbon::today();

        Attendance::factory()->create(['student_id' => $present->id, 'class_id' => $class->id, 'date' => $date, 'status' => 'present']);
        Attendance::factory()->absent()->create(['student_id' => $absent->id, 'class_id' => $class->id, 'date' => $date]);
        Attendance::factory()->excused('مرض')->create(['student_id' => $excused->id, 'class_id' => $class->id, 'date' => $date]);

        $message = AttendanceMessage::build($class, $date, Attendance::with('student')->where('class_id', $class->id)->get());

        $this->assertStringContainsString('إجمالي التلاميذ: 3', $message);
        $this->assertStringContainsString('الحاضرون: 1', $message);
        $this->assertStringContainsString('الغائبون: 1', $message);
        $this->assertStringContainsString('سارة بناني', $message);
        $this->assertStringContainsString('بعذر: مرض', $message);
        $this->assertStringNotContainsString('ياسين العلوي', $message);
    }

    public function test_message_page_shows_generated_text_for_admin(): void
    {
        $admin = User::factory()->admin()->create();
        $class = SchoolClass::factory()->create();
        $student = Student::factory()->create(['class_id' => $class->id, 'name' => 'مريم بناني']);

        Attendance::factory()->absent()->create([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'date' => Carbon::today(),
        ]);

        $this->actingAs($admin)
            ->get('/messages?class='.$class->id)
            ->assertOk()
            ->assertSee('مريم بناني')
            ->assertSee('الغائبون: 1');
    }

    public function test_message_page_says_when_no_attendance_is_recorded(): void
    {
        $admin = User::factory()->admin()->create();
        $class = SchoolClass::factory()->create();

        $this->actingAs($admin)
            ->get('/messages?class='.$class->id)
            ->assertOk()
            ->assertSee('لا حضور مسجل لهذا اليوم');
    }
}
