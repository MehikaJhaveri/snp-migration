<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteIdentity extends Model
{
    protected $table = 'site_identity';
    protected $fillable = [
        'address',
        'header_name',
        'sitelogo',
        'loginsitelogo',
        'status',
    ];

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function block()
    {
        return $this->belongsTo(Block::class);
    }
    public function demand()
    {
        return $this->belongsToMany(Demand::class, 'demand_awc');
    }
    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }
}
