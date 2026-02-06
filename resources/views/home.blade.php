@extends('layouts.app')

@section('title', 'HomeWork - Система учета домашних заданий')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <h1 class="display-4 mb-4">Добро пожаловать в HomeWork</h1>
                <p class="lead mb-4">
                    Система для учета выполнения домашних заданий студентами
                </p>

                <div class="row mt-5">
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <i class="fas fa-user-graduate fa-3x text-primary mb-3"></i>
                                <h4 class="card-title">Для студентов</h4>
                                <p class="card-text">
                                    Отслеживайте свои задания, следите за дедлайнами и получайте обратную связь от преподавателей
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <i class="fas fa-chalkboard-teacher fa-3x text-success mb-3"></i>
                                <h4 class="card-title">Для преподавателей</h4>
                                <p class="card-text">
                                    Создавайте задания, отслеживайте прогресс студентов и оставляйте обратную связь
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-5">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-tachometer-alt"></i> Перейти в панель управления
                        </a>
                    @else
                        <div class="d-grid gap-2 d-md-block">
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg me-2">
                                <i class="fas fa-sign-in-alt"></i> Войти в систему
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-user-plus"></i> Зарегистрироваться
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
@endsection
