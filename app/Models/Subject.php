<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

     protected $fillable = ['subject_name', 'subject_code', 'description'];

    public function assessments()
    {
        return $this->hasMany(Assessment::class);
    }

    public function classAssignments()
    {
        return $this->hasMany(ClassAssignment::class);
    }
}
