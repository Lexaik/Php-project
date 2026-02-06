@extends('layouts.app')

@section('title', 'Редактирование задания')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Редактирование задания</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('assignments.update', $assignment) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="student_id" class="form-label">Студент</label>
                                <select class="form-select @error('student_id') is-invalid @enderror"
                                        id="student_id" name="student_id" required>
                                    @foreach($students as $student)
                                        <option value="{{ $student->id }}"
                                            {{ $assignment->student_id == $student->id || old('student_id') == $student->id ? 'selected' : '' }}>
                                            {{ $student->name }} ({{ $student->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('student_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="title" class="form-label">Название задания</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror"
                                       id="title" name="title" value="{{ old('title', $assignment->title) }}" required>
                                @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Описание</label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                          id="description" name="description" rows="5" required>{{ old('description', $assignment->description) }}</textarea>
                                @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="due_date" class="form-label">Срок сдачи</label>
                                <input type="date" class="form-control @error('due_date') is-invalid @enderror"
                                       id="due_date" name="due_date" value="{{ old('due_date', $assignment->due_date->format('Y-m-d')) }}" required>
                                @error('due_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">Статус</label>
                                <select class="form-select @error('status') is-invalid @enderror"
                                        id="status" name="status" required>
                                    <option value="pending" {{ old('status', $assignment->status) == 'pending' ? 'selected' : '' }}>Ожидает</option>
                                    <option value="in_progress" {{ old('status', $assignment->status) == 'in_progress' ? 'selected' : '' }}>В процессе</option>
                                    <option value="completed" {{ old('status', $assignment->status) == 'completed' ? 'selected' : '' }}>Выполнено</option>
                                    <option value="late" {{ old('status', $assignment->status) == 'late' ? 'selected' : '' }}>Просрочено</option>
                                </select>
                                @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="score" class="form-label">Оценка (0-100)</label>
                                <input type="number" class="form-control @error('score') is-invalid @enderror"
                                       id="score" name="score" min="0" max="100"
                                       value="{{ old('score', $assignment->score) }}">
                                @error('score')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="feedback" class="form-label">Обратная связь</label>
                                <textarea class="form-control @error('feedback') is-invalid @enderror"
                                          id="feedback" name="feedback" rows="3">{{ old('feedback', $assignment->feedback) }}</textarea>
                                @error('feedback')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('assignments.show', $assignment) }}" class="btn btn-secondary">Отмена</a>
                                <button type="submit" class="btn btn-primary">Сохранить изменения</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
