<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fee extends Model
{
    protected $fillable = [

        'fee_name',
        'amount',
        'grade_level',
        'school_year',
        'semester',
        'category'
    ];

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}