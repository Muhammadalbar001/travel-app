<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $guarded = ['id'];

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }
}