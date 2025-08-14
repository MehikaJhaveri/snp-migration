<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Awc extends Model
{
    protected $table = 'awc';
    protected $fillable = [
        'district_id',
        'block_id',
        'supervisor_id',
        'center_id',
        'center_name',
        'center_address',
        'status',
    ];


    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function block()
    {
        return $this->belongsTo(Block::class);
    }
    public function demand()
    {
        return $this->belongsToMany(Demand::class, 'demand_awc');
    }
    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }
}
