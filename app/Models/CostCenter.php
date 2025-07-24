<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CostCenter extends Model
{
    protected $fillable = [
        'id',
        'costcenter_desc',
        'created_by',
        'updated_by',
    ];
}
