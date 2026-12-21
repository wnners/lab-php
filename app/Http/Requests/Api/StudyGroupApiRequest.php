<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudyGroupApiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $groupId = $this->route('group')?->id;
        $required = $this->isMethod('PATCH') ? 'sometimes' : 'required';

        return [
            'specialty_id' => [$required, 'integer', 'exists:specialties,id'],
            'code' => [
                $required,
                'string',
                'min:2',
                'max:145',
                'regex:/^[А-ЯЁ]{1,2}-\d{2}-\d{2}[А-ЯЁ]$/u',
                Rule::unique('study_groups', 'code')->ignore($groupId),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'course' => [$required, 'integer', 'between:1,4'],
            'students_count' => [$required, 'integer', 'between:5,40'],
            'start_year' => [$required, 'integer', 'between:2000,'.date('Y')],
            'is_budget' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Поле «:attribute» обязательно.',
            'string' => 'Поле «:attribute» должно быть строкой.',
            'integer' => 'Поле «:attribute» должно быть целым числом.',
            'boolean' => 'Поле «:attribute» должно быть логическим значением.',
            'code.min' => 'Код группы — не менее :min символов.',
            'code.max' => 'Код группы — не более :max символов.',
            'code.unique' => 'Группа с таким кодом уже существует.',
            'code.regex' => 'Код группы должен быть в формате П-24-67Б.',
            'between' => 'Поле «:attribute» — от :min до :max.',
            'exists' => 'Выбранное значение поля «:attribute» не найдено.',
        ];
    }

    public function attributes(): array
    {
        return [
            'specialty_id' => 'Специальность',
            'code' => 'Код группы',
            'description' => 'Описание',
            'course' => 'Курс',
            'students_count' => 'Количество студентов',
            'start_year' => 'Год начала обучения',
            'is_budget' => 'Бюджет',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('is_budget') && is_string($this->input('is_budget'))) {
            $this->merge([
                'is_budget' => match (mb_strtolower($this->input('is_budget'))) {
                    'yes' => true,
                    'no' => false,
                    default => $this->input('is_budget'),
                },
            ]);
        }
    }
}
