<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CdpoAcceptance  extends Model
{
    protected $fillable = [
        'demand_id',
        'batch_id',
        'lot_id',
        'created_by',
        'recieved_hcm',
        'recieved_thr',
        'block_id',
        'remark',
    ];


    public function demand()
    {
        return $this->belongsTo(Demand::class);
    }

    public function awc()
    {
        return $this->belongsTo(Awc::class, 'block_id');
    }

    public function demandAwc()
    {
        return $this->belongsTo(DemandAwc::class, 'demand_awc_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function block()
    {
        return $this->belongsTo(Block::class);
    }
}
