<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Requests\PasswordUpdateRequest;

class ProfileController extends Controller
{
    /**
     * Показать страницу профиля
     */
    public function show()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    /**
     * Показать форму редактирования профиля
     */
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    /**
     * Обновить профиль пользователя
     */
    public function update(ProfileUpdateRequest $request)
    {
        $user = Auth::user();
        $user->update($request->validated());

        return redirect()->route('profile.show')
            ->with('success', 'Профиль успешно обновлен.');
    }

    /**
     * Показать форму смены пароля
     */
    public function editPassword()
    {
        return view('profile.edit-password');
    }

    /**
     * Обновить пароль пользователя
     */
    public function updatePassword(PasswordUpdateRequest $request)
    {
        Auth::user()->update([
            'password' => Hash::make($request->validated()['password']),
        ]);

        return redirect()->route('profile.show')
            ->with('success', 'Пароль успешно изменен.');
    }
}
