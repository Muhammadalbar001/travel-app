<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $guarded = ['id'];

    // Siapa yang pesan?
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Rute mana yang dipesan?
    public function route()
    {
        return $this->belongsTo(Route::class);
    }

    // Pakai mobil apa? (Bisa null jika belum ditentukan agen)
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    // Supirnya siapa? (Bisa null jika belum ditentukan agen)
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}