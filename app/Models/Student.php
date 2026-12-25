<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['admission_no', 'name', 'school_class_id', 'guardian_phone', 'gender', 'photo'];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function marks()
    {
        return $this->hasMany(Mark::class);
    }

    public function balance(): int
    {
        return $this->schoolClass->fee - (int) $this->payments()->sum('amount');
    }
}
