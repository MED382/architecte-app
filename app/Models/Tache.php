<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tache extends Model
{
    protected $fillable = [
        'titre',
        'description',
        'statut',
        'projet_id',
        'user_id'
    ];

    public function projet() {
        return $this->belongsTo(Projet::class);
    }
}