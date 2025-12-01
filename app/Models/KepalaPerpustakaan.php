<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class KepalaPerpustakaan extends Authenticatable
{
    protected $table = 'kepala_perpustakaan';

    protected $fillable = [
        'nama', 'email', 'password'
    ];

    protected $hidden = [
        'password',
    ];
}
