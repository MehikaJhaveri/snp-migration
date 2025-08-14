<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DemandLabReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'demand_id',
        'lab_name',
        'test_report_date',
        'report',
        'remarks',
        'status',
        'quantity',
        'type'
    ];

    // Relationship to Demand
    public function demand()
    {
        return $this->belongsTo(Demand::class);
    }
}
