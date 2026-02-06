<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Hash;

class StrongPassword implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (strlen($value) < 8) {
            $fail('Пароль должен содержать минимум 8 символов.');
        }

        if (!preg_match('/[A-Z]/', $value)) {
            $fail('Пароль должен содержать хотя бы одну заглавную букву.');
        }

        if (!preg_match('/[a-z]/', $value)) {
            $fail('Пароль должен содержать хотя бы одну строчную букву.');
        }

        if (!preg_match('/[0-9]/', $value)) {
            $fail('Пароль должен содержать хотя бы одну цифру.');
        }

        if (!preg_match('/[^A-Za-z0-9]/', $value)) {
            $fail('Пароль должен содержать хотя бы один специальный символ.');
        }
    }
}
