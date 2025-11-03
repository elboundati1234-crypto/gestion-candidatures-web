<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Professionnel extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'poste',
        'description',
        'entreprise',
        'ville',
        'date_debut',
        'date_fin',
        'motif_sortie',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
