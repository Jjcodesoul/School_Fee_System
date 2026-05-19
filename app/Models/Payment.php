<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    // In app/Models/Payment.php
    protected $fillable = [
    'student_id',
    'fee_id',
    'amount_paid',
    'payment_method', 
    'payment_date',
];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function fee()
    {
        return $this->belongsTo(Fee::class);
    }
}