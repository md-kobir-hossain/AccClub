<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class teacherModel extends Model
{
    protected $table = 'faculty_panel';

    protected $fillable = [
    'name',
    'role',
    'department',
    'timeperiod',
    'image',
    'facebook',
    'instagram',
    'linkedin',
];

}
