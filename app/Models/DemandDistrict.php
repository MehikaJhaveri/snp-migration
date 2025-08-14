<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemandDistrict extends Model
{
    protected $table = 'demand_district';
    protected $fillable = [
        "demand_id",
        "district_id",        
    ];

     public function district()
    {
        return $this->hasOne(District::class, 'id', 'district_id');
    }
}
