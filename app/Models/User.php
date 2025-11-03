<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the condidas for the user.
     */
    public function condidas()
    {
        return $this->hasMany(Condida::class);
    }

    /**
     * Get the diplomes for the user.
     */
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
    // Add this method to the User model
    public function personality()
    {
    return $this->hasOne(Personality::class);
    }
    public function skill()
    {
    return $this->hasOne(Skill::class);
    }
    public function test()
    {
    return $this->hasOne(Test::class);
    }
    public function extra()
    {
        return $this->hasOne(Extra::class);
    }
    public function condida()
    {
        return $this->hasOne(Extra::class);
    }

    public function isAdmin()
    {
        return $this->usertype === 'admin'; // Assuming 'usertype' is the field that determines admin status
    }
    public function contact()
    {
        return $this->hasMany(Contact::class);
    }
}
