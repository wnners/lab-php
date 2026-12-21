<?php

namespace Database\Seeders;

use App\Models\Discipline;
use App\Models\Specialty;
use App\Models\StudyGroup;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $developer = Specialty::factory()->create([
            'code' => '06130100',
            'name' => 'Разработчик программного обеспечения',
        ]);
        $specialties = Specialty::factory()->count(2)->create()->prepend($developer);

        $fixed = [
            [
                'code' => 'П-24-67Б',
                'description' => 'Студенты: Адиль, Влад, Ильяр, Батыр, Жандос, Жан, Милана, Кирилл.',
                'course' => 3,
                'students_count' => 8,
                'start_year' => 2024,
                'is_budget' => true,
            ],
            [
                'code' => 'П-24-68Б',
                'description' => 'Группа разработчиков программного обеспечения.',
                'course' => 3,
                'students_count' => 11,
                'start_year' => 2024,
                'is_budget' => true,
            ],
            [
                'code' => 'П-24-66Б',
                'description' => 'Группа разработчиков программного обеспечения.',
                'course' => 3,
                'students_count' => 10,
                'start_year' => 2024,
                'is_budget' => false,
            ],
            [
                'code' => 'П-25-65Б',
                'description' => 'Группа разработчиков программного обеспечения.',
                'course' => 2,
                'students_count' => 12,
                'start_year' => 2025,
                'is_budget' => true,
            ],
            [
                'code' => 'П-23-69Б',
                'description' => 'Группа разработчиков программного обеспечения.',
                'course' => 4,
                'students_count' => 9,
                'start_year' => 2023,
                'is_budget' => false,
            ],
        ];

        $fixedGroups = collect();

        foreach ($fixed as $group) {
            $fixedGroups->push(StudyGroup::factory()->create([...$group, 'specialty_id' => $developer->id]));
        }

        $groups = StudyGroup::factory()->count(22)->recycle($specialties)->create()->concat($fixedGroups);
        $disciplines = Discipline::factory()->count(12)->create();

        foreach ($groups as $group) {
            $group->disciplines()->sync($disciplines->random(rand(2, 5))->pluck('id')->all());
        }
    }
}
