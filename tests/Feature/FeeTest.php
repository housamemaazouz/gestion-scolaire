<?php

namespace Tests\Feature;

use App\Models\Fee;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class FeeTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_cannot_access_fees(): void
    {
        $teacher = User::factory()->create();

        $this->actingAs($teacher)->get('/fees')->assertForbidden();
    }

    public function test_generate_creates_fees_for_active_students_only(): void
    {
        $admin = User::factory()->admin()->create();
        $class = SchoolClass::factory()->create();
        Student::factory()->count(3)->create(['class_id' => $class->id, 'status' => 'active']);
        Student::factory()->create(['class_id' => $class->id, 'status' => 'left']);

        $month = Carbon::now()->format('Y-m');

        $this->actingAs($admin)->post('/fees/generate', ['month' => $month])->assertRedirect();

        $this->assertSame(3, Fee::where('month', $month)->count());
    }

    public function test_generate_is_idempotent(): void
    {
        $admin = User::factory()->admin()->create();
        $class = SchoolClass::factory()->create();
        Student::factory()->count(2)->create(['class_id' => $class->id]);
        $month = Carbon::now()->format('Y-m');

        $this->actingAs($admin)->post('/fees/generate', ['month' => $month]);
        $this->actingAs($admin)->post('/fees/generate', ['month' => $month]);

        $this->assertSame(2, Fee::where('month', $month)->count());
    }

    public function test_fee_can_be_marked_paid_and_back_to_unpaid(): void
    {
        $admin = User::factory()->admin()->create();
        $fee = Fee::factory()->create(['month' => Carbon::now()->format('Y-m')]);

        $this->actingAs($admin)->post('/fees/'.$fee->id.'/toggle');
        $this->assertNotNull($fee->fresh()->paid_at);

        $this->actingAs($admin)->post('/fees/'.$fee->id.'/toggle');
        $this->assertNull($fee->fresh()->paid_at);
    }

    public function test_unpaid_list_shows_only_unpaid_fees(): void
    {
        $admin = User::factory()->admin()->create();
        $month = Carbon::now()->format('Y-m');

        Fee::factory()->paid()->create(['month' => $month]);
        $unpaid = Fee::factory()->create(['month' => $month]);

        $this->actingAs($admin)
            ->get('/fees?month='.$month.'&status=unpaid')
            ->assertOk()
            ->assertSee($unpaid->student->name);
    }

    public function test_amount_can_be_updated(): void
    {
        $admin = User::factory()->admin()->create();
        $fee = Fee::factory()->create(['amount' => 350]);

        $this->actingAs($admin)->put('/fees/'.$fee->id, ['amount' => 400])->assertRedirect();

        $this->assertEquals(400, (float) $fee->fresh()->amount);
    }
}
