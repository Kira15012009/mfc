@extends('layouts.app')

@section('title', 'Редактирование отделения')

@section('content')
<div class="form-card">
    <form action="{{ route('departments.update', $department) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Название отделения</label>
            <input type="text" name="name" class="form-control" value="{{ $department->name }}" required>
        </div>
        <div class="form-group">
            <label>Адрес</label>
            <input type="text" name="address" class="form-control" value="{{ $department->address }}" required>
        </div>
        <div class="form-group">
            <label>Телефон</label>
            <input type="text" name="phone" class="form-control" value="{{ $department->phone }}">
        </div>
        <button type="submit" class="btn btn-primary">Обновить</button>
        <a href="{{ route('departments.index') }}" class="btn btn-secondary">Отмена</a>
    </form>
</div>
@endsection