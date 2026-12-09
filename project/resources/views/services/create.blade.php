@extends('layouts.app')

@section('title', 'Новая услуга')

@section('content')
<div class="form-card">
    <form action="{{ route('services.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Название услуги</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Код услуги (уникальный)</label>
            <input type="text" name="code" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Стоимость (руб.)</label>
            <input type="number" name="price" class="form-control" step="0.01" value="0" required>
        </div>
        <button type="submit" class="btn btn-primary">Сохранить</button>
        <a href="{{ route('services.index') }}" class="btn btn-secondary">Отмена</a>
    </form>
</div>
@endsection