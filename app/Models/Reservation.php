<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable=[
        'statut_reservation',
        'date_reservation',
        'quantite_reservation',
        'user_id',
        'stock_id',
    ];

    public function Stock()
    {
        return $this->belongsTo(Stock::class);
    }

    public function User()
    {
        return $this->belongsTo(User::class);
    }

    public function Delivery()
    {
        return $this->hasMany(Delivery::class);
    }
}
