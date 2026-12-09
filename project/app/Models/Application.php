<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = ['applicant_id', 'department_id', 'status', 'comment'];

    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'application_services')->withPivot('quantity')->withTimestamps();
    }
}