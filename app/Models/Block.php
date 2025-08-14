<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Block extends Model
{
    public function district()
    {
        return $this->belongsTo(District::class, 'dst_id', 'id');
    }
    public function demands()
    {
        return $this->belongsToMany(Demand::class, 'demand_blocks');
    }
    public function supervisor()
    {
        return $this->hasMany(UserDetail::class, 'block_id', 'id');
    }
}
