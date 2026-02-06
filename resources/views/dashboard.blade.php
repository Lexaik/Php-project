@extends('layouts.app')

@section('title', 'Панель управления')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">
                <i class="fas fa-tachometer-alt text-primary"></i> Панель управления
            </h2>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('assignments.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Создать задание
                </a>
            @endif
        </div>

        <!-- Статистика -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card border-primary">
                    <div class="card-body text-center">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-subtitle mb-2 text-muted">Все задания</h6>
                                <h3 class="card-title mb-0">{{ $totalAssignments }}</h3>
                            </div>
                            <i class="fas fa-tasks fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card border-warning">
                    <div class="card-body text-center">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-subtitle mb-2 text-muted">В процессе</h6>
                                <h3 class="card-title mb-0">{{ $inProgressAssignments }}</h3>
                            </div>
                            <i class="fas fa-spinner fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card border-success">
                    <div class="card-body text-center">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-subtitle mb-2 text-muted">Выполнено</h6>
                                <h3 class="card-title mb-0">{{ $completedAssignments }}</h3>
                            </div>
                            <i class="fas fa-check-circle fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card border-danger">
                    <div class="card-body text-center">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-subtitle mb-2 text-muted">Просрочено</h6>
                                <h3 class="card-title mb-0">{{ $lateAssignments }}</h3>
                            </div>
                            <i class="fas fa-exclamation-circle fa-2x text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Список заданий -->
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-list"></i>
                    @if(auth()->user()->isAdmin())
                        Все задания
                    @else
                        Мои задания
                    @endif
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                        <tr>
                            <th>Название</th>
                            @if(auth()->user()->isAdmin())
                                <th>Студент</th>
                            @endif
                            <th>Срок сдачи</th>
                            <th>Статус</th>
                            <th>Оценка</th>
                            <th>Действия</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($assignments as $assignment)
                            <tr>
                                <td>{{ $assignment->title }}</td>
                                @if(auth()->user()->isAdmin())
                                    <td>{{ $assignment->student->name ?? 'Неизвестно' }}</td>
                                @endif
                                <td>
                                    {{ $assignment->due_date->format('d.m.Y') }}
                                    @if($assignment->due_date->isPast() && $assignment->status != 'completed')
                                        <span class="badge bg-danger ms-1">Просрочено</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $assignment->status_color }}">
                                        {{ $assignment->status_text }}
                                    </span>
                                </td>
                                <td>
                                    @if($assignment->score)
                                        <span class="badge bg-info">{{ $assignment->score }}/100</span>
                                    @else
                                        <span class="text-muted">Не оценено</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('assignments.show', $assignment) }}"
                                           class="btn btn-outline-info" title="Просмотр">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        @if(!auth()->user()->isAdmin() && $assignment->status != 'completed')
                                            <button type="button" class="btn btn-outline-primary"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#submitModal{{ $assignment->id }}"
                                                    title="Изменить статус">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        @endif

                                        @if(auth()->user()->isAdmin())
                                            <a href="{{ route('assignments.edit', $assignment) }}"
                                               class="btn btn-outline-warning" title="Редактировать">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('assignments.destroy', $assignment) }}"
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger"
                                                        onclick="return confirm('Удалить задание?')"
                                                        title="Удалить">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->isAdmin() ? '6' : '5' }}" class="text-center py-4">
                                    <i class="fas fa-inbox fa-2x text-muted mb-3"></i>
                                    <p class="text-muted">Задания не найдены</p>
                                    @if(auth()->user()->isAdmin())
                                        <a href="{{ route('assignments.create') }}" class="btn btn-primary">
                                            Создать первое задание
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($assignments->hasPages())
                <div class="card-footer bg-white">
                    {{ $assignments->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Модальные окна для изменения статуса -->
    @foreach($assignments as $assignment)
        @if(!auth()->user()->isAdmin() && $assignment->status != 'completed')
            <div class="modal fade" id="submitModal{{ $assignment->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('assignments.submit', $assignment) }}" method="POST">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">Изменить статус задания</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p><strong>{{ $assignment->title }}</strong></p>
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
                                    <div class="form-text">
                                        При выборе "Задание выполнено" будет зафиксировано время сдачи
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                                <button type="submit" class="btn btn-primary">Сохранить изменения</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endforeach

@endsection

@push('styles')
    <style>
        .table > :not(caption) > * > * {
            padding: 1rem 0.75rem;
            vertical-align: middle;
        }

        .btn-group-sm > .btn {
            border-radius: 0.25rem;
        }

        .card {
            border: 1px solid rgba(0,0,0,.125);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
    </style>
@endpush
