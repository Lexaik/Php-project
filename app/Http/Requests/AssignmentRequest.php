<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssignmentRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->user()->isAdmin(); // Только администраторы
    }

    public function rules()
    {
        $rules = [
            'student_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'due_date' => 'required|date|after:today',
        ];

        // Для обновления добавляем дополнительные правила
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['status'] = 'required|in:pending,in_progress,completed,late';
            $rules['score'] = 'nullable|integer|min:0|max:100';
            $rules['feedback'] = 'nullable|string|max:1000';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'student_id.required' => 'Выберите студента.',
            'student_id.exists' => 'Выбранный студент не существует.',
            'title.required' => 'Название задания обязательно.',
            'title.max' => 'Название не должно превышать 255 символов.',
            'description.required' => 'Описание задания обязательно.',
            'description.min' => 'Описание должно содержать минимум 10 символов.',
            'due_date.required' => 'Дата сдачи обязательна.',
            'due_date.date' => 'Введите корректную дату.',
            'due_date.after' => 'Дата сдачи должна быть в будущем.',
            'status.required' => 'Статус обязателен.',
            'status.in' => 'Выбран недопустимый статус.',
            'score.integer' => 'Оценка должна быть числом.',
            'score.min' => 'Оценка не может быть меньше 0.',
            'score.max' => 'Оценка не может быть больше 100.',
            'feedback.max' => 'Обратная связь не должна превышать 1000 символов.',
        ];
    }
}
