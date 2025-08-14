<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Demand extends Model
{
    protected $fillable = [
        "from_date",
        "to_date",
        'fci_id',
        "quantity",
        "hcm_number",
        "thr_number",
        "dswo",
        "awc",
        "fci_docs",
        "supplier_docs",
        "supplier_id",
        "quantity_unit",
        "hcm_unit",
        "thr_unit",
        "status",

    ];
    public function supplier()
    {
        return $this->hasOne(User::class, 'id', 'supplier_id');
    }
    public function demandBlock()
    {
        return $this->hasMany(DemandBlock::class, 'demand_id', 'id');
    }
    public function demandDistrict()
    {
        return $this->hasMany(DemandDistrict::class, 'demand_id', 'id');
    }
    public function districts()
    {
        return $this->belongsToMany(District::class, 'demand_district');
    }
    public function awc()
    {
        return $this->belongsToMany(Awc::class, 'demand_awc');
    }

    public function blocks()
    {
        return $this->belongsToMany(Block::class, 'demand_block');
    }
    public function supervisor()
    {
        return $this->belongsToMany(User::class, 'demand_supervisor', 'demand_id', 'supervisor_id');
    }
    public function fci()
    {
        return $this->hasOne(User::class, 'id', 'fci_id');
    }
    public function demand_awc()
    {
        return $this->hasMany(DemandAwc::class, 'demand_id', 'id');
    }
    public function ingredientSource()
    {
        return $this->hasMany(DemandIngredientSource::class, 'demand_id', 'id');
    }
    public function demandLabReport()
    {
        return $this->hasMany(DemandLabReport::class, 'demand_id', 'id');
    }
    public function quantityUnit()
    {
        return $this->hasOne(Unit::class, 'id', 'quantity_unit');
    }
    public function demandStatus()
    {
        return $this->hasOne(DemandStatus::class, 'demand_id', 'id')->orderBy('id', 'desc');
    }
    public function generateBatch()
    {
        return $this->hasOne(DemandBatch::class, 'demand_id', 'id');
    }
    public function generateBatches()
    {
        return $this->hasMany(DemandBatch::class, 'demand_id', 'id');
    }
    public function dispatch()
    {
        return $this->hasOne(DemandDispatch::class, 'demand_id', 'id');
    }
    public function dispatches()
    {
        return $this->hasMany(DemandDispatch::class, 'demand_id', 'id');
    }
}
