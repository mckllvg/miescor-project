<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CostCenter extends Model
{
    protected $fillable = [
        'id',
        'cost_center_name',
        'cost_center_desc',
        'created_by',
        'updated_by',
    ];
}
