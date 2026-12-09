@extends('layouts.app')

@section('title', 'Главное меню')

@section('content')
<div class="dashboard-grid">
    <a href="{{ route('applicants.index') }}" class="dash-card">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--primary-color)" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
        <h3>Заявители</h3>
        <p>База граждан и представителей</p>
    </a>

    <a href="{{ route('services.index') }}" class="dash-card">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--primary-color)" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
        <h3>Услуги</h3>
        <p>Каталог предоставляемых услуг</p>
    </a>

    <a href="{{ route('departments.index') }}" class="dash-card">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--primary-color)" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
        <h3>Отделения</h3>
        <p>Филиалы МФЦ и их адреса</p>
    </a>

    <a href="{{ route('applications.index') }}" class="dash-card">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--primary-color)" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
        <h3>Заявления</h3>
        <p>Учет поданных заявлений</p>
    </a>

    @if(auth()->user()->role === 'admin')
    <a href="{{ route('users.index') }}" class="dash-card">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--primary-color)" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
        <h3>Пользователи</h3>
        <p>Управление доступами системы</p>
    </a>
    @endif
</div>
@endsection