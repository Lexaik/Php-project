@extends('layouts.app')

@section('title', $assignment->title)

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">{{ $assignment->title }}</h5>
                            <span class="badge bg-{{ [
                            'pending' => 'secondary',
                            'in_progress' => 'warning',
                            'completed' => 'success',
                            'late' => 'danger'
                        ][$assignment->status] ?? 'secondary' }}">
                            {{ [
                                'pending' => 'Ожидает',
                                'in_progress' => 'В процессе',
                                'completed' => 'Выполнено',
                                'late' => 'Просрочено'
                            ][$assignment->status] ?? $assignment->status }}
                        </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <h6 class="text-muted mb-2">Описание задания</h6>
                            <p class="mb-0">{{ $assignment->description }}</p>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Студент</h6>
                                <p class="mb-0">{{ $assignment->student->name ?? 'Неизвестно' }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Срок сдачи</h6>
                                <p class="mb-0">
                                    {{ $assignment->due_date->format('d.m.Y') }}
                                    @if($assignment->due_date->isPast() && $assignment->status != 'completed')
                                        <span class="badge bg-danger ms-1">Просрочено</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        @if($assignment->submitted_at)
                            <div class="mb-4">
                                <h6 class="text-muted mb-2">Дата сдачи</h6>
                                <p class="mb-0">{{ $assignment->submitted_at->format('d.m.Y H:i') }}</p>
                            </div>
                        @endif

                        @if($assignment->score)
                            <div class="mb-4">
                                <h6 class="text-muted mb-2">Оценка</h6>
                                <div class="d-flex align-items-center">
                                    <div class="progress flex-grow-1 me-3" style="height: 20px;">
                                        <div class="progress-bar bg-info" role="progressbar"
                                             style="width: {{ $assignment->score }}%">
                                            {{ $assignment->score }}%
                                        </div>
                                    </div>
                                    <span class="badge bg-info fs-6">{{ $assignment->score }}/100</span>
                                </div>
                            </div>
                        @endif

                        @if($assignment->feedback)
                            <div class="mb-4">
                                <h6 class="text-muted mb-2">Обратная связь</h6>
                                <div class="alert alert-info">
                                    {{ $assignment->feedback }}
                                </div>
                            </div>
                        @endif

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Назад к списку
                            </a>

                            @if(auth()->user()->isAdmin())
                                <div class="btn-group">
                                    <a href="{{ route('assignments.edit', $assignment) }}" class="btn btn-warning">
                                        <i class="fas fa-edit"></i> Редактировать
                                    </a>
                                </div>
                            @elseif($assignment->status != 'completed')
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#submitModal">
                                    <i class="fas fa-paper-plane"></i> Изменить статус
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Модальное окно для изменения статуса (только для студентов) -->
    @if(!auth()->user()->isAdmin() && $assignment->status != 'completed')
        <div class="modal fade" id="submitModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('assignments.submit', $assignment) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Изменить статус задания</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Статус задания</label>
                                <select name="status" class="form-select" required>
                                    <option value="in_progress" {{ $assignment->status == 'in_progress' ? 'selected' : '' }}>
                                        В процессе выполнения
                                    </option>
                                    <option value="completed" {{ $assignment->status == 'completed' ? 'selected' : '' }}>
                                        Задание выполнено
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                            <button type="submit" class="btn btn-primary">Сохранить</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection
