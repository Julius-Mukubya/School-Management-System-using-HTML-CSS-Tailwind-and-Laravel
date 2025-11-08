<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentFee extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 
        'fee_structure_id', 
        'amount',
        'amount_paid',
        'balance',
        'status'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'balance' => 'decimal:2',
    ];

    protected $appends = ['calculated_balance'];

    /**
     * Get the calculated balance (amount - amount_paid)
     */
    public function getCalculatedBalanceAttribute()
    {
        return $this->amount - $this->amount_paid;
    }

    /**
     * Get the balance attribute, ensuring it's always calculated correctly
     */
    public function getBalanceAttribute($value)
    {
        // Always return the calculated balance instead of stored value
        return $this->amount - $this->amount_paid;
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function feeStructure()
    {
        return $this->belongsTo(FeeStructure::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}