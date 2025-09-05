<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = ([
        'firstname',
        'lastname',
        'middlename',
        'gender',
        'emailaddress',
        'contactno',
        'position',
        'status'
    ]);
}
