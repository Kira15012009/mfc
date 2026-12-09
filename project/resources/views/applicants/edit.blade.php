@extends('layouts.app')

@section('title', 'Редактирование заявителя')

@section('content')
<div class="form-card">
    <form action="{{ route('applicants.update', $applicant) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label>ФИО</label>
            <input type="text" name="full_name" class="form-control" value="{{ $applicant->full_name }}" required>
        </div>
        <div class="form-group">
            <label>Роль</label>
            <select name="role" class="form-control" required>
                <option value="Заявитель" {{ $applicant->role === 'Заявитель' ? 'selected' : '' }}>Заявитель</option>
                <option value="Представитель" {{ $applicant->role === 'Представитель' ? 'selected' : '' }}>Представитель</option>
            </select>
        </div>
        <div class="form-group">
            <label>Телефон</label>
            <input type="text" name="phone" class="form-control" value="{{ $applicant->phone }}">
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $applicant->email }}">
        </div>
        <button type="submit" class="btn btn-primary">Обновить</button>
        <a href="{{ route('applicants.index') }}" class="btn btn-secondary">Отмена</a>
    </form>
</div>
@endsection