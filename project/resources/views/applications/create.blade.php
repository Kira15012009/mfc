@extends('layouts.app')

@section('title', 'Новое заявление')

@section('content')
<div class="form-card">
    <form action="{{ route('applications.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Заявитель</label>
            <select name="applicant_id" class="form-control" required>
                @foreach($applicants as $applicant)
                    <option value="{{ $applicant->id }}">{{ $applicant->full_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Отделение</label>
            <select name="department_id" class="form-control" required>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Статус</label>
            <select name="status" class="form-control" required>
                <option value="Новое">Новое</option>
                <option value="В работе">В работе</option>
                <option value="Готово">Готово</option>
                <option value="Отказ">Отказ</option>
            </select>
        </div>
        <div class="form-group">
            <label>Услуги (выберите нужные)</label>
            <select name="services[]" class="form-control" multiple style="height: 120px;">
                @foreach($services as $service)
                    <option value="{{ $service->id }}">{{ $service->name }} ({{ $service->price }} ₽)</option>
                @endforeach
            </select>
            <small style="color: var(--text-muted); font-size: 12px;">Зажмите Ctrl (или Cmd), чтобы выбрать несколько</small>
        </div>
        <div class="form-group">
            <label>Комментарий (необязательно)</label>
            <textarea name="comment" class="form-control" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Создать</button>
        <a href="{{ route('applications.index') }}" class="btn btn-secondary">Отмена</a>
    </form>
</div>
@endsection