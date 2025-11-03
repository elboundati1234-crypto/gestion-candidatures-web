<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diplome extends Model
{
    protected $fillable = [
        'user_id', 'titre', 'etablissement', 'ville', 'date_debut', 'date_fin', 'mention', 'note',
    ];

    // Relation avec l'utilisateur (un diplôme appartient à un utilisateur)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
