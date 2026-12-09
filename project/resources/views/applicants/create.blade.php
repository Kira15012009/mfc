@extends('layouts.app')

@section('title', 'Новый заявитель')

@section('content')
<div class="form-card">
    <form action="{{ route('applicants.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>ФИО</label>
            <input type="text" name="full_name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Роль</label>
            <select name="role" class="form-control" required>
                <option value="Заявитель">Заявитель</option>
                <option value="Представитель">Представитель</option>
            </select>
        </div>
        <div class="form-group">
            <label>Телефон</label>
            <input type="text" name="phone" class="form-control">
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Сохранить</button>
        <a href="{{ route('applicants.index') }}" class="btn btn-secondary">Отмена</a>
    </form>
</div>
@endsection