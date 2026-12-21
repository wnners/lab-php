<?php

namespace Database\Factories;

use App\Models\Specialty;
use Illuminate\Database\Eloquent\Factories\Factory;

class SpecialtyFactory extends Factory
{
    protected $model = Specialty::class;

    public function definition(): array
    {
        return [
            'code' => fake()->unique()->numerify('0613####'),
            'name' => fake()->unique()->randomElement([
                'Информационные системы',
                'Вычислительная техника и информационные сети',
                'Инженерия искусственного интеллекта',
                'Кибербезопасность',
                'Сетевое и системное администрирование',
                'Аналитика данных',
                'Робототехника и мехатроника',
                'Информационная безопасность',
            ]),
        ];
    }
}
