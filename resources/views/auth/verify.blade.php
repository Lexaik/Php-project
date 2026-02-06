@extends('layouts.app')

@section('title', 'Подтверждение Email')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">Подтверждение Email адреса</h4>
                    </div>
                    <div class="card-body">
                        @if (session('resent'))
                            <div class="alert alert-success" role="alert">
                                На ваш email отправлена новая ссылка для подтверждения.
                            </div>
                        @endif

                        <p>
                            Перед продолжением, пожалуйста, проверьте вашу электронную почту
                            на наличие ссылки для подтверждения.
                        </p>

                        <p>
                            Если вы не получили письмо,
                        <form method="POST" action="{{ route('verification.resend') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-link p-0">
                                нажмите здесь, чтобы отправить повторно
                            </button>
                        </form>.
                        </p>

                        <div class="mt-4">
                            <a href="{{ route('dashboard') }}" class="btn btn-primary">
                                Перейти в панель управления
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
