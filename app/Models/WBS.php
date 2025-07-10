<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WBS extends Model
{
    protected $fillable = [
        'id',
        'project_name',
        'project_desc',
        'wbs',
        'created_by',
        'updated_by',
    ];
}
