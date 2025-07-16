<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SAPPermission extends Model
{
    protected $fillable = [
        'role_id',
        'name',
        'sap_roles',
    ];
}
