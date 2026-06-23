<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Projet extends Model
{
    protected $fillable = [
        'nom',
        'description',
        'date_debut',
        'date_fin',
        'statut',
        'client_id',
        'architecte_id'
    ];

    public function client() {
        return $this->belongsTo(Client::class);
    }

    public function architecte() {
        return $this->belongsTo(User::class, 'architecte_id');
    }

    public function taches() {
        return $this->hasMany(Tache::class);
    }
}