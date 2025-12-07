<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $fillable = [
        'quantite',
        'prix_unitaire',
        'drug_id',
        'drugstore_id',
    ];

    public function Drug()
    {
        return $this->belongsTo(Drug::class);
    }

    public function DrugStore()
    {
        return $this->belongsTo(DrugStore::class);
    }

    public function Reservation()
    {
        return $this->hasMany(Reservation::class);
    }
}
