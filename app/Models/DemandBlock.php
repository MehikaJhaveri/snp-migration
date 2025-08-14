<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemandBlock extends Model
{
    protected $table = 'demand_block';
    protected $fillable = [
        "demand_id",
        "block_id",        
    ];

     public function block()
    {
        return $this->hasOne(Block::class, 'id', 'block_id');
    }
}
