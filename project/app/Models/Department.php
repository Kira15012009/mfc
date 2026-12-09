<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'address', 'phone'];

    public function services()
    {
        return $this->belongsToMany(Service::class, 'department_services');
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}