<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Attendance>
 */
class AttendanceFactory extends Factory
{
    protected $model = Attendance::class;

    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'class_id' => fn (array $attributes) => Student::find($attributes['student_id'])?->class_id,
            'date' => now()->toDateString(),
            'status' => Attendance::PRESENT,
            'reason' => null,
            'recorded_by' => null,
        ];
    }

    public function absent(?string $reason = null): static
    {
        return $this->state(fn () => [
            'status' => Attendance::ABSENT,
            'reason' => $reason,
        ]);
    }

    public function excused(string $reason = 'مرض'): static
    {
        return $this->state(fn () => [
            'status' => Attendance::EXCUSED,
            'reason' => $reason,
        ]);
    }
}
