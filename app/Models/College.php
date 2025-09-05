<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class College extends Model
{
    protected $fillable = ([
        'collegename',
        'abbr',
        'chairperson',
        'description',
        'status'
    ]);
}
