<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Student Model
 * 
 * This model represents a student in the school management system.
 * It contains all personal and academic information about students.
 * 
 * @property int $id Primary key
 * @property int $user_id Foreign key to users table
 * @property string $admission_number Unique student admission number
 * @property string $first_name Student's first name
 * @property string $last_name Student's last name
 * @property date $date_of_birth Student's birth date
 * @property string $gender Student's gender
 * @property string $address Student's residential address
 * @property string $parent_contact Parent's contact information
 * @property date $enrollment_date Date when student was enrolled
 * @property int $class_id Current class ID
 * @property int $section_id Current section ID
 * @property string $status Current enrollment status
 * @property \Carbon\Carbon $created_at Timestamp of creation
 * @property \Carbon\Carbon $updated_at Timestamp of last update
 * 
 * @method static Student create(array $data) Create a new student
 * @method static Student find(int $id) Find a student by ID
 * 
 * @package App\Models
 */
class Student extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
     protected $fillable = [
        'user_id', 'admission_number', 'first_name', 'last_name',
        'date_of_birth', 'gender', 'address', 'parent_contact',
        'enrollment_date', 'class_id', 'section_id', 'status'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_of_birth' => 'date',
        'enrollment_date' => 'date'
    ];

    /**
     * Get the user account associated with the student
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the class where the student is enrolled
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    /**
     * Get the section where the student is enrolled
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    /**
     * Get all parents/guardians of the student
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function parents()
    {
        return $this->hasMany(ParentGuardian::class);
    }

    /**
     * Get all attendance records for the student
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Get all grades/marks for the student
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    /**
     * Get all fee records for the student
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function fees()
    {
        return $this->hasMany(StudentFee::class);
    }

    /**
     * Get all payment records made by/for the student
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get all library book issues for the student
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function bookIssues()
    {
        return $this->hasMany(BookIssue::class);
    }
}
