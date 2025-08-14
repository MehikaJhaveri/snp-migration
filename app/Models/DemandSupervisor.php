<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemandSupervisor extends Model
{
    protected $fillable = [
        "demand_id",
        "supervisor_id",        
    ];
}
