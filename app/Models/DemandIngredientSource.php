<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DemandIngredientSource extends Model
{
    use HasFactory;

    protected $table = 'demand_ingredient_sources';

    protected $fillable = [
        'type',
        'name',
        'price',
        'quantity',
        'seller_name',
        'bill',
        'demand_id',
        'created_by',
        'unit_id',
    ];

    // Relationships
    public function demand()
    {
        return $this->belongsTo(Demand::class);
    }

    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function unit()
    {
        return $this->hasOne(unit::class, 'id', 'unit_id');
    }
}
