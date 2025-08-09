<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminSubMember extends Model
{
    // Specify custom table name (optional if follows Laravel convention)
    protected $table = 's_member';

    // Optionally specify fillable fields to protect from mass-assignment vulnerability
    protected $fillable = [
        'name',
        'role',
        'image',
        'facebook',
        'instagram',
        'linkedin',
    ];
}
