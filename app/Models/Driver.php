<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $guarded = ['id'];

    // Supir bekerja untuk agen mana?
    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }

    // Akun login si supir
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}