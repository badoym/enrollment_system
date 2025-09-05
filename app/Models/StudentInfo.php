<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentInfo extends Model
{
    protected $fillable = ([
        'firstname',
        'lastname',
        'middlename',
        'course_id',
        'yearlevel',
        'status',
    ]);
}
