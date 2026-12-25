<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};

class Notice extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['title'];
}
