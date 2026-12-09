@extends('layouts.app')

@section('title', 'Новое отделение')

@section('content')
<div class="form-card">
    <form action="{{ route('departments.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Название отделения</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Адрес</label>
            <input type="text" name="address" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Телефон</label>
            <input type="text" name="phone" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Сохранить</button>
        <a href="{{ route('departments.index') }}" class="btn btn-secondary">Отмена</a>
    </form>
</div>
@endsection