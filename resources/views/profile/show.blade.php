@extends('layouts.app')

@section('title', 'Мой профиль')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-user-circle me-2"></i>Мой профиль
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Информация о пользователе -->
                        <div class="mb-4">
                            <h6 class="text-muted mb-3">Основная информация</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted small mb-1">Имя</label>
                                    <p class="mb-0 fs-5">{{ $user->name }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted small mb-1">Email</label>
                                    <p class="mb-0 fs-5">{{ $user->email }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted small mb-1">Роль</label>
                                    <p class="mb-0">
                                    <span class="badge bg-{{ $user->isAdmin() ? 'primary' : 'success' }}">
                                        {{ $user->isAdmin() ? 'Администратор' : 'Студент' }}
                                    </span>
                                    </p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted small mb-1">Дата регистрации</label>
                                    <p class="mb-0">{{ $user->created_at->format('d.m.Y H:i') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Статистика пользователя -->
                        @if(!$user->isAdmin())
                            <div class="mb-4">
                                <h6 class="text-muted mb-3">Статистика заданий</h6>
                                <div class="row">
                                    <div class="col-md-3 col-6 mb-3">
                                        <div class="text-center">
                                            <div class="fs-2 fw-bold text-primary">
                                                {{ $user->assignments()->count() }}
                                            </div>
                                            <div class="text-muted small">Всего заданий</div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-6 mb-3">
                                        <div class="text-center">
                                            <div class="fs-2 fw-bold text-warning">
                                                {{ $user->assignments()->where('status', 'in_progress')->count() }}
                                            </div>
                                            <div class="text-muted small">В процессе</div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-6 mb-3">
                                        <div class="text-center">
                                            <div class="fs-2 fw-bold text-success">
                                                {{ $user->assignments()->where('status', 'completed')->count() }}
                                            </div>
                                            <div class="text-muted small">Выполнено</div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-6 mb-3">
                                        <div class="text-center">
                                            <div class="fs-2 fw-bold text-danger">
                                                {{ $user->assignments()->where('status', 'late')->count() }}
                                            </div>
                                            <div class="text-muted small">Просрочено</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Кнопки действий -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Назад
                            </a>
                            <a href="{{ route('profile.edit') }}" class="btn btn-primary">
                                <i class="fas fa-edit me-1"></i> Редактировать профиль
                            </a>
                            <a href="{{ route('profile.password.edit') }}" class="btn btn-outline-primary">
                                <i class="fas fa-key me-1"></i> Сменить пароль
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
