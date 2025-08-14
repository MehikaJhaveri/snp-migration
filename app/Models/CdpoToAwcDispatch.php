<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CdpoToAwcDispatch extends Model
{
    use HasFactory;

    protected $table = 'cdpo_to_awc_dispatches';

    protected $fillable = [
        'demand_id',
        'batch_id',
        'lot_id',
        'awc_id',
        'created_by',
        'block_id',
        'recieved_hcm',
        'recieved_thr',
        'remark',
    ];

    // Relationships
    public function demand()
    {
        return $this->belongsTo(Demand::class);
    }

    public function batch()
    {
        return $this->belongsTo(DemandBatch::class, 'batch_id');
    }

    public function lot()
    {
        return $this->belongsTo(DemandDispatch::class, 'lot_id');
    }

    public function awc()
    {
        return $this->belongsTo(Awc::class, 'awc_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function block()
    {
        return $this->belongsTo(Block::class, 'block_id');
    }
    public function awc_acceptence()
    {
        return $this->belongsTo(AwcAcceptance::class, 'id', 'sub_lot_id');
    }
}
