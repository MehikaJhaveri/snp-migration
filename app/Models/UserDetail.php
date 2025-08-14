<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserDetail extends Model
{
    protected $fillable = [
        "block_id",
        "district_id",
        'user_id',
        'supervisor_id',
        'awc_id'
    ];
    public function block()
    {
        return $this->belongsTo(Block::class, 'block_id', 'id');
    }
    public function district()
    {
        return $this->belongsTo(District::class, 'district_id', 'id');
    }
    public function awc()
    {
        return $this->belongsTo(Awc::class, 'user_id', 'supervisor_id');
    }
}
