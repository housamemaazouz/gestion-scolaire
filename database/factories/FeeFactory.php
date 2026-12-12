<?php

namespace Database\Factories;

use App\Models\Fee;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Fee>
 */
class FeeFactory extends Factory
{
    protected $model = Fee::class;

    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'month' => now()->format('Y-m'),
            'amount' => config('school.monthly_fee'),
            'paid_at' => null,
            'note' => null,
        ];
    }

    public function paid(): static
    {
        return $this->state(fn () => ['paid_at' => now()->subDays(5)]);
    }
}
