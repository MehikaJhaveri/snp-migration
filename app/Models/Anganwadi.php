<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anganwadi extends Model
{
    protected $fillable = [
        "name",
        "husband_name",
        'mobile',
        "email",
        "age",
        'since_working',
        'address',
        'dob'
    ];
}
