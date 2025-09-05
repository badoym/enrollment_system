<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = ([
        'subject',
        'section',
        'day',
        'time',
        'schoolyear',
        'unit',
        'limit',
        'teacher_id',
        'status'
    ]);
}
