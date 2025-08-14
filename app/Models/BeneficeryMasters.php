<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BeneficeryMasters extends Model
{
    protected $fillable = [
        'beneficery_id',
        "name",
        "husband_or_father_name",
        'mobile',
        "email",
        'dob',
    ];
}
