<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    use HasFactory;

    protected $fillable = [
        'subject_id', 'class_id', 'assessment_type', 'assessment_name',
        'max_marks', 'date', 'term_id'
    ];

    protected $casts = [
        'date' => 'date',
        'max_marks' => 'decimal:2'
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    public function term()
    {
        return $this->belongsTo(Term::class);
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
}
