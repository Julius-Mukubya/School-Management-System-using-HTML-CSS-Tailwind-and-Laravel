<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'employee_id', 'first_name', 'last_name',
        'date_of_birth', 'qualification', 'specialization',
        'hire_date', 'phone', 'address'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'hire_date' => 'date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function classAssignments()
    {
        return $this->hasMany(ClassAssignment::class);
    }

    public function timetables()
    {
        return $this->hasMany(Timetable::class);
    }
}
