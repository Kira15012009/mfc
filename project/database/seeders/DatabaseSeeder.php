<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Service;
use App\Models\Department;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Создаем Администратора
        User::create([
            'login' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Создаем Сотрудника
        User::create([
            'login' => 'manager',
            'password' => Hash::make('manager123'),
            'role' => 'employee',
        ]);

        // Базовые услуги
        Service::create(['name' => 'Выдача паспорта РФ', 'code' => 'PASSPORT', 'price' => 300]);
        Service::create(['name' => 'Регистрация по месту жительства', 'code' => 'REGISTRATION', 'price' => 0]);
        Service::create(['name' => 'Получение СНИЛС', 'code' => 'SNILS', 'price' => 0]);

        // Отделения
        Department::create(['name' => 'МФЦ Центральный', 'address' => 'ул. Ленина, д. 10', 'phone' => '+7 (8422) 111-222']);
        Department::create(['name' => 'МФЦ Засвияжский', 'address' => 'ул. Промышленная, д. 5', 'phone' => '+7 (8422) 333-444']);
    }
}