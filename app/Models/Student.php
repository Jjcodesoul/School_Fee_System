<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [

        'student_id',
        'full_name',
        'grade_level',
        'section',
        'guardian_name',
        'contact_number'
    ];

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function totalPayments()
    {
        return $this->payments()->sum('amount_paid');
    }

    public function totalFees()
    {
        return Fee::where(
            'grade_level',
            $this->grade_level
        )->sum('amount');
    }

    public function balance()
    {
        return $this->totalFees() - $this->totalPayments();
    }
}