<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agency extends Model
{
    protected $guarded = ['id'];

    // Milik siapa agen ini?
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Agen punya banyak armada mobil
    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }

    // Agen punya banyak supir
    public function drivers()
    {
        return $this->hasMany(Driver::class);
    }

    // Agen melayani banyak rute/jurusan
    public function routes()
    {
        return $this->hasMany(Route::class);
    }
}