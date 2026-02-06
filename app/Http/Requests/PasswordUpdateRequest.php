<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\CurrentPassword;
use App\Rules\StrongPassword;

class PasswordUpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'current_password' => ['required', new CurrentPassword],
            'password' => ['required', 'confirmed', new StrongPassword],
        ];
    }

    public function messages()
    {
        return [
            'current_password.required' => 'Текущий пароль обязателен для заполнения.',
            'password.required' => 'Новый пароль обязателен для заполнения.',
            'password.confirmed' => 'Пароли не совпадают.',
        ];
    }
}
