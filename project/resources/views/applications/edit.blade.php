@extends('layouts.app')

@section('title', 'Редактирование заявления')

@section('content')
<div class="form-card">
    <form action="{{ route('applications.update', $application) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Заявитель</label>
            <select name="applicant_id" class="form-control" required>
                @foreach($applicants as $applicant)
                    <option value="{{ $applicant->id }}" {{ $application->applicant_id == $applicant->id ? 'selected' : '' }}>
                        {{ $applicant->full_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Отделение</label>
            <select name="department_id" class="form-control" required>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}" {{ $application->department_id == $department->id ? 'selected' : '' }}>
                        {{ $department->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Статус</label>
            <select name="status" class="form-control" required>
                <option value="Новое" {{ $application->status === 'Новое' ? 'selected' : '' }}>Новое</option>
                <option value="В работе" {{ $application->status === 'В работе' ? 'selected' : '' }}>В работе</option>
                <option value="Готово" {{ $application->status === 'Готово' ? 'selected' : '' }}>Готово</option>
                <option value="Отказ" {{ $application->status === 'Отказ' ? 'selected' : '' }}>Отказ</option>
            </select>
        </div>
        <div class="form-group">
            <label>Услуги</label>
            <select name="services[]" class="form-control" multiple style="height: 120px;">
                @foreach($services as $service)
                    <option value="{{ $service->id }}" {{ in_array($service->id, $selectedServices) ? 'selected' : '' }}>
                        {{ $service->name }} ({{ $service->price }} ₽)
                    </option>
                @endforeach
            </select>
            <small style="color: var(--text-muted); font-size: 12px;">Зажмите Ctrl (или Cmd), чтобы выбрать несколько</small>
        </div>
        <div class="form-group">
            <label>Комментарий</label>
            <textarea name="comment" class="form-control" rows="3">{{ $application->comment }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Обновить</button>
        <a href="{{ route('applications.index') }}" class="btn btn-secondary">Отмена</a>
    </form>
</div>
@endsection