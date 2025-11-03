<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personality extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'MBTItype',
        'note',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
