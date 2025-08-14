<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DemandStatus extends Model
{
    use HasFactory;

    protected $table = 'demand_status';

    protected $fillable = [
        'demand_id',
        'created_by',
        'status',
        'reason',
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
}
