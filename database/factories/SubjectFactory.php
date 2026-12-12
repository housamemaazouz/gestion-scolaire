<?php

namespace Database\Factories;

use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subject>
 */
class SubjectFactory extends Factory
{
    protected $model = Subject::class;

    public function definition(): array
    {
        return [
            'class_id' => SchoolClass::factory(),
            'name' => fake()->randomElement(['اللغة العربية', 'الرياضيات', 'الفرنسية', 'النشاط العلمي']),
            'coefficient' => 1,
        ];
    }
}
