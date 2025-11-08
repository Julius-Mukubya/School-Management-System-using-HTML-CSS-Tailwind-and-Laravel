<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParentGuardian extends Model
{
    use HasFactory;

     protected $table = 'parents';

    protected $fillable = [
        'student_id', 'first_name', 'last_name', 'relationship',
        'phone', 'email', 'address'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
