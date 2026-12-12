<?php

namespace Database\Factories;

use App\Models\SchoolClass;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SchoolClass>
 */
class SchoolClassFactory extends Factory
{
    protected $model = SchoolClass::class;

    public function definition(): array
    {
        return [
            'name' => 'القسم '.fake()->unique()->randomLetter(),
            'level' => fake()->randomElement(config('school.levels')),
            'teacher_id' => null,
            'room' => 'قاعة '.fake()->numberBetween(1, 12),
            'capacity' => 30,
        ];
    }
}
