<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'price'];

    public function departments()
    {
        return $this->belongsToMany(Department::class, 'department_services');
    }

    public function applications()
    {
        return $this->belongsToMany(Application::class, 'application_services')->withPivot('quantity')->withTimestamps();
    }
}