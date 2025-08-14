<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DemandDispatch extends Model
{
    use HasFactory;

    // Table associated with the model
    protected $table = 'demand_dispatch';

    // Primary key column
    protected $primaryKey = 'id';

    // Set the attributes that are mass assignable
    protected $fillable = [
        'block_id',
        'remark',
        'batch_id',
        'demand_id',
        'thr_no_of_pkt',
        'hcm_no_of_pkt',
        'created_by',
    ];

    public function demand()
    {
        return $this->belongsTo(Demand::class, 'demand_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function demandBatch()
    {
        return $this->belongsTo(DemandBatch::class, 'batch_id');
    }

    public function block()
    {
        return $this->belongsTo(Block::class, 'block_id');
    }
    public function awc()
    {
        return $this->belongsTo(Awc::class, 'block_id');
    }
    public function accept_cdpo()
    {
        return $this->belongsTo(CdpoAcceptance::class, 'id', 'lot_id');
    }
    public function dispatch_cdpo()
    {
        return $this->belongsTo(CdpoToAwcDispatch::class, 'id', 'lot_id');
    }
}
