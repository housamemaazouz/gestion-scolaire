<?php

namespace Database\Factories;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Support\DemoData;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition(): array
    {
        $index = fake()->unique()->numberBetween(1, 5000);
        $person = DemoData::studentName($index);

        return [
            'registration_no' => '2026-'.str_pad((string) $index, 3, '0', STR_PAD_LEFT),
            'name' => $person['name'],
            'class_id' => SchoolClass::factory(),
            'gender' => $person['gender'],
            'birth_date' => fake()->dateTimeBetween('-12 years', '-6 years')->format('Y-m-d'),
            'guardian_name' => DemoData::guardianName($index, $person['name']),
            'guardian_phone' => DemoData::phone($index),
            'guardian_relation' => fake()->randomElement(['الأب', 'الأم', 'الوصي']),
            'status' => 'active',
            'notes' => null,
        ];
    }
}
