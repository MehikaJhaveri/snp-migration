<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AwcDistributesPacket extends Model
{
    use HasFactory;

    protected $fillable = [
        'demand_id',
        'hcm_numbers',
        'thr_numbers',
    ];

    public function beneficery()
    {
        return $this->belongsTo(BeneficeryMasters::class, 'beneficiary_id');
    }
}
