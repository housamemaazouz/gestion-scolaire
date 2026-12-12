<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Fee;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_shows_key_numbers(): void
    {
        $admin = User::factory()->admin()->create();
        $class = SchoolClass::factory()->create();
        $student = Student::factory()->create(['class_id' => $class->id]);

        Attendance::factory()->absent()->create([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'date' => Carbon::today(),
        ]);
        Fee::factory()->create(['student_id' => $student->id, 'month' => Carbon::now()->format('Y-m')]);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('التلاميذ المسجلون')
            ->assertSee('غيابات هذا الأسبوع')
            ->assertSee('واجبات غير مؤداة');
    }

    public function test_teacher_dashboard_hides_finance_block(): void
    {
        $teacher = User::factory()->create();
        SchoolClass::factory()->create(['teacher_id' => $teacher->id]);

        $this->actingAs($teacher)
            ->get('/dashboard')
            ->assertOk()
            ->assertDontSee('واجبات غير مؤداة');
    }
}
