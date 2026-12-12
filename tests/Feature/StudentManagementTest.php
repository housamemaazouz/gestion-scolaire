<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_student(): void
    {
        $admin = User::factory()->admin()->create();
        $class = SchoolClass::factory()->create();

        $response = $this->actingAs($admin)->post('/students', [
            'name' => 'سلمى التازي',
            'registration_no' => '2026-901',
            'class_id' => $class->id,
            'gender' => 'female',
            'guardian_name' => 'محمد التازي',
            'guardian_phone' => '0612345678',
            'guardian_relation' => 'الأب',
            'status' => 'active',
        ]);

        $student = Student::firstWhere('registration_no', '2026-901');

        $this->assertNotNull($student);
        $this->assertSame('سلمى التازي', $student->name);
        $response->assertRedirect(route('students.show', $student));
    }

    public function test_teacher_cannot_create_a_student(): void
    {
        $teacher = User::factory()->create();
        $class = SchoolClass::factory()->create();

        $this->actingAs($teacher)->post('/students', [
            'name' => 'تلميذ جديد',
            'registration_no' => '2026-902',
            'class_id' => $class->id,
            'gender' => 'male',
            'guardian_name' => 'ولي الأمر',
            'guardian_phone' => '0600000000',
            'status' => 'active',
        ])->assertForbidden();

        $this->assertDatabaseMissing('students', ['registration_no' => '2026-902']);
    }

    public function test_students_can_be_filtered_by_class(): void
    {
        $admin = User::factory()->admin()->create();
        $classA = SchoolClass::factory()->create(['name' => 'القسم أ', 'level' => 'الأولى ابتدائي']);
        $classB = SchoolClass::factory()->create(['name' => 'القسم ب', 'level' => 'الثانية ابتدائي']);

        Student::factory()->create(['class_id' => $classA->id, 'name' => 'ياسين العلوي']);
        Student::factory()->create(['class_id' => $classB->id, 'name' => 'مريم بناني']);

        $this->actingAs($admin)
            ->get('/students?class='.$classA->id)
            ->assertOk()
            ->assertSee('ياسين العلوي')
            ->assertDontSee('مريم بناني');
    }

    public function test_teacher_only_sees_students_of_own_classes(): void
    {
        $teacher = User::factory()->create();
        $ownClass = SchoolClass::factory()->create(['teacher_id' => $teacher->id]);
        $otherClass = SchoolClass::factory()->create();

        Student::factory()->create(['class_id' => $ownClass->id, 'name' => 'تلميذ قسمي']);
        Student::factory()->create(['class_id' => $otherClass->id, 'name' => 'تلميذ قسم آخر']);

        $this->actingAs($teacher)
            ->get('/students')
            ->assertOk()
            ->assertSee('تلميذ قسمي')
            ->assertDontSee('تلميذ قسم آخر');
    }
}
