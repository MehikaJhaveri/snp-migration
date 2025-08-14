<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DemandBatch extends Model
{
    use HasFactory;

    // Table associated with the model
    protected $table = 'demand_batch';

    // Primary key column
    protected $primaryKey = 'id';

    // Set the attributes that are mass assignable
    protected $fillable = [
        'thr_no_of_pkt',
        'thr_manufctr_date',
        'thr_expiry_date',
        'hcm_no_of_pkt',
        'hcm_manufctr_date',
        'hcm_expiry_date',
        'remark',
        'demand_id',
        'created_by',
    ];

    protected $hidden = [];

    protected $dates = [
        'manufctr_date',
        'expiry_date',
    ];

    public function demand()
    {
        return $this->belongsTo(Demand::class, 'demand_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
