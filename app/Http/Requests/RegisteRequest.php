<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\StrongPassword;

class RegisterRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Все пользователи могут регистрироваться
    }

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Zа-яА-ЯёЁ\s\-]+$/u'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', new StrongPassword],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Поле имени обязательно для заполнения.',
            'name.regex' => 'Имя может содержать только буквы, пробелы и дефисы.',
            'email.required' => 'Поле email обязательно для заполнения.',
            'email.email' => 'Введите корректный email адрес.',
            'email.unique' => 'Этот email уже зарегистрирован.',
            'password.required' => 'Поле пароля обязательно для заполнения.',
            'password.confirmed' => 'Пароли не совпадают.',
        ];
    }
}
