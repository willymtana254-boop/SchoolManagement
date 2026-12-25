<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = ['student_id', 'date', 'present'];

    protected function casts(): array
    {
        return ['present' => 'boolean', 'date' => 'date'];
    }
}
