<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DrugStore extends Model
{
    protected $fillable=[
        'nom_drugstore',
        'addresse',
        'ville',
        'localisation',
        'telephone',
        'email_drugstore',
        'user_id',
    ];

    public function Stock()
    {
        return $this->hasMany(Stock::class);
    }

    public function User()
    {
        return $this->belongsTo(User::class);
    }
}
