<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};

class Event extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['title', 'event_date'];
}
