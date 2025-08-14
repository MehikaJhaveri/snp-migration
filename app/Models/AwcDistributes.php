<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AwcDistributes extends Model
{
    use HasFactory;

    protected $fillable = [
        'demand_id',
        'sub_lot_id',
        'beneficiary_id',
        'packets_id',
    ];

    public function beneficery()
    {
        return $this->belongsTo(BeneficeryMasters::class, 'beneficiary_id');
    }
}
