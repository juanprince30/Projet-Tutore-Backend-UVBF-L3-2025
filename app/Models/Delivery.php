<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    protected $fillable = [
        'date_livraison',
        'statut_livraison',
        'addresse_livraison',
        'localisation_livraison',
        'user_id',
        'reservation_id',
    ];

    public function User()
    {
        return $this->belongsTo(User::class);
    }

    public function Reservation()
    {
        return $this->belongsTo(Reservation::class);
    }
}
