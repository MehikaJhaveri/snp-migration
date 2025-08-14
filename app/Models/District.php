<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    protected $fillable = [
        "district_name",
        "district_code",
        'state_id'
    ];

    public function district()
    {
        return $this->belongsTo(District::class, 'dst_id','id');
    }

    public function demands()
    {
        return $this->belongsToMany(Demand::class, 'demand_district');
    }


}
