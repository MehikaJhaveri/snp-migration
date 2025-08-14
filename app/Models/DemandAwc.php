<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemandAwc extends Model
{
    protected $table = 'demand_awc';
    protected $fillable = [
        "demand_id",
        "awc_id",
        "hcm",
        "hcm_unit",
        "thr",
        "thr_unit",
    ];

    public function block()
    {
        return $this->hasOne(Awc::class, 'id', 'awc_id');
    }
    public function awc()
    {
        return $this->hasOne(Awc::class, 'id', 'awc_id');
    }
    public function demand()
    {
        return $this->hasOne(Demand::class, 'id', 'demand_id');
    }
    public function hcmUnit()
    {
        return $this->hasOne(Unit::class, 'id', 'hcm_unit');
    }
    public function thrUnit()
    {
        return $this->hasOne(Unit::class, 'id', 'thr_unit');
    }
}
