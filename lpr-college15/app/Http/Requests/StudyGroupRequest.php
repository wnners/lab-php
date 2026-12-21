<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudyGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $groupId = $this->route('studyGroup')?->id;

        return [
            'specialty_id' => ['required', 'integer', 'exists:specialties,id'],
            'code' => [
                'required',
                'string',
                'min:2',
                'max:145',
                'regex:/^[А-ЯЁ]{1,2}-\d{2}-\d{2}[А-ЯЁ]$/u',
                Rule::unique('study_groups', 'code')->ignore($groupId),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'course' => ['required', 'integer', 'between:1,4'],
            'students_count' => ['required', 'integer', 'between:5,40'],
            'start_year' => ['required', 'integer', 'between:2000,'.date('Y')],
            'is_budget' => ['boolean'],
            'disciplines' => ['nullable', 'array'],
            'disciplines.*' => ['integer', 'exists:disciplines,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Поле «:attribute» обязательно.',
            'string' => 'Поле «:attribute» должно быть строкой.',
            'integer' => 'Поле «:attribute» должно быть целым числом.',
            'boolean' => 'Поле «:attribute» должно быть логическим значением.',
            'array' => 'Поле «:attribute» должно быть списком.',
            'code.min' => 'Код группы — не менее :min символов.',
            'code.max' => 'Код группы — не более :max символов.',
            'code.unique' => 'Группа с таким кодом уже существует.',
            'code.regex' => 'Код группы должен быть в формате П-24-67Б.',
            'description.max' => 'Описание — не более :max символов.',
            'between' => 'Поле «:attribute» — от :min до :max.',
            'exists' => 'Выбранное значение поля «:attribute» не найдено.',
            'disciplines.*.integer' => 'Некорректная дисциплина.',
            'disciplines.*.exists' => 'Выбрана несуществующая дисциплина.',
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
            'disciplines' => 'Дисциплины',
            'disciplines.*' => 'Дисциплина',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_budget' => $this->boolean('is_budget')]);
    }
}
