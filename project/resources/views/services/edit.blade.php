@extends('layouts.app')

@section('title', 'Редактирование услуги')

@section('content')
<div class="form-card">
    <form action="{{ route('services.update', $service) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Название услуги</label>
            <input type="text" name="name" class="form-control" value="{{ $service->name }}" required>
        </div>
        <div class="form-group">
            <label>Код услуги</label>
            <input type="text" name="code" class="form-control" value="{{ $service->code }}" required>
        </div>
        <div class="form-group">
            <label>Стоимость (руб.)</label>
            <input type="number" name="price" class="form-control" step="0.01" value="{{ $service->price }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Обновить</button>
        <a href="{{ route('services.index') }}" class="btn btn-secondary">Отмена</a>
    </form>
</div>
@endsection