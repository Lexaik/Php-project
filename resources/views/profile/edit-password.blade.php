@extends('layouts.app')

@section('title', 'Смена пароля')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-key me-2"></i>Смена пароля
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('profile.password.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="current_password" class="form-label">Текущий пароль</label>
                                <input type="password"
                                       class="form-control @error('current_password') is-invalid @enderror"
                                       id="current_password"
                                       name="current_password"
                                       required>
                                @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Для безопасности введите ваш текущий пароль.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Новый пароль</label>
                                <input type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       id="password"
                                       name="password"
                                       required>
                                @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Пароль должен содержать минимум 8 символов.
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label">Подтверждение нового пароля</label>
                                <input type="password"
                                       class="form-control"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       required>
                                <div class="form-text">
                                    Введите новый пароль еще раз для подтверждения.
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('profile.show') }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-1"></i> Отмена
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-key me-1"></i> Сменить пароль
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Подсказки по созданию надежного пароля -->
                <div class="card mt-3">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="fas fa-lightbulb me-2"></i>Как создать надежный пароль
                        </h6>
                        <ul class="list-unstyled small mb-0">
                            <li><i class="fas fa-check text-success me-2"></i>Используйте минимум 8 символов</li>
                            <li><i class="fas fa-check text-success me-2"></i>Добавьте заглавные и строчные буквы</li>
                            <li><i class="fas fa-check text-success me-2"></i>Добавьте цифры и специальные символы</li>
                            <li><i class="fas fa-check text-success me-2"></i>Не используйте личную информацию</li>
                            <li><i class="fas fa-check text-success me-2"></i>Используйте разные пароли для разных сервисов</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const passwordInput = document.getElementById('password');
                const passwordStrength = document.createElement('div');
                passwordStrength.className = 'mt-2';

                passwordInput.parentNode.appendChild(passwordStrength);

                passwordInput.addEventListener('input', function() {
                    const password = this.value;
                    let strength = 0;
                    let message = '';
                    let color = 'danger';

                    // Проверка длины
                    if (password.length >= 8) strength++;

                    // Проверка на наличие заглавных и строчных букв
                    if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;

                    // Проверка на наличие цифр
                    if (/\d/.test(password)) strength++;

                    // Проверка на наличие специальных символов
                    if (/[^a-zA-Z0-9]/.test(password)) strength++;

                    // Определение уровня сложности
                    switch(strength) {
                        case 0:
                        case 1:
                            message = 'Слабый пароль';
                            color = 'danger';
                            break;
                        case 2:
                            message = 'Средний пароль';
                            color = 'warning';
                            break;
                        case 3:
                            message = 'Хороший пароль';
                            color = 'info';
                            break;
                        case 4:
                            message = 'Надежный пароль';
                            color = 'success';
                            break;
                    }

                    passwordStrength.innerHTML = `
            <div class="progress" style="height: 5px;">
                <div class="progress-bar bg-${color}"
                     style="width: ${strength * 25}%"></div>
            </div>
            <small class="text-${color} mt-1 d-block">
                <i class="fas fa-${color === 'success' ? 'check-circle' : 'exclamation-circle'} me-1"></i>
                ${message}
            </small>
        `;
                });
            });
        </script>
    @endpush
@endsection
