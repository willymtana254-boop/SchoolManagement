<?php
namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Mark extends Model
{
    protected $fillable = ['subject','exam','score'];
}