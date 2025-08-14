<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Villege extends Model
{
    public function block()
    {
        return $this->belongsTo(Block::class, 'block_id','id');
    }
}
