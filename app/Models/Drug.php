<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Drug extends Model
{
    protected $fillable=[
        'nom_drug',
        'code_barre',
        'photo_drug',
        'description',
    ];

    public function Stock()
    {
        return $this->hasMany(Stock::class);
    }
}
