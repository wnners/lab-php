<?php

namespace Database\Factories;

use App\Models\Specialty;
use App\Models\StudyGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudyGroupFactory extends Factory
{
    protected $model = StudyGroup::class;

    public function definition(): array
    {
        $course = fake()->numberBetween(1, 4);
        $startYear = 2026 - $course + 1;

        return [
            'specialty_id' => Specialty::factory(),
            'code' => sprintf(
                'П-%02d-%02d%s',
                $startYear % 100,
                fake()->unique()->numberBetween(10, 59),
                fake()->randomElement(['А', 'Б', 'В'])
            ),
            'description' => fake()->optional()->sentence(6),
            'course' => $course,
            'students_count' => fake()->numberBetween(15, 30),
            'start_year' => $startYear,
            'is_budget' => fake()->boolean(70),
        ];
    }
}
