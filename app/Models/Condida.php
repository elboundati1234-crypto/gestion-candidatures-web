<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Condida extends Model
{
    protected $fillable = [
        'user_id', 'nom', 'prenom', 'datenaissence', 'email', 'adresse', 'tel',
    ];

    // Relation avec l'utilisateur (un condida appartient à un utilisateur)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function diplomes()
    {
        return $this->hasMany(Diplome::class);
    }

    public function langues()
    {
        return $this->hasMany(Langue::class);
    }

    public function professionnels()
    {
        return $this->hasMany(Professionnel::class);
    }

    public function personalities()
    {
        return $this->hasMany(Personality::class);
    }

    public function skills()
    {
        return $this->hasMany(Skill::class);
    }

    public function tests()
    {
        return $this->hasMany(Test::class);
    }

    public function extras()
    {
        return $this->hasMany(Extra::class);
    }
}
