<?php

namespace Database\Factories;

use App\Models\Discipline;
use Illuminate\Database\Eloquent\Factories\Factory;

class DisciplineFactory extends Factory
{
    protected $model = Discipline::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'Математика',
                'Русский язык и литература',
                'Казахский язык и литература',
                'История Казахстана',
                'Иностранный язык',
                'Физическая культура',
                'Информатика',
                'Основы программирования',
                'Веб-программирование',
                'Базы данных',
                'Алгоритмы и структуры данных',
                'Компьютерные сети',
            ]),
        ];
    }
}
