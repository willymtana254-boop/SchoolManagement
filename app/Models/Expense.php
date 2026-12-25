<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};

class Expense extends Model
{
    use SoftDeletes;

    protected $fillable = ['description', 'amount', 'spent_on'];
}
