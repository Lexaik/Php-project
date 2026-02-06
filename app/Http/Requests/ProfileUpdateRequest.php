<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Авторизованные пользователи
    }

    public function rules()
    {
        $userId = auth()->id();

        return [
            'name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Zа-яА-ЯёЁ\s\-]+$/u'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($userId),
            ],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Поле имени обязательно для заполнения.',
            'name.regex' => 'Имя может содержать только буквы, пробелы и дефисы.',
            'email.required' => 'Поле email обязательно для заполнения.',
            'email.email' => 'Введите корректный email адрес.',
            'email.unique' => 'Этот email уже используется другим пользователем.',
        ];
    }
}
