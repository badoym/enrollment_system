<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnrollStudent extends Model
{
    protected $fillable = ([
        'student_id',
        'subject_id',
        'school_year_id',
    ]);
}
