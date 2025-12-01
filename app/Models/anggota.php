<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggota'; // nama tabel sesuai database
    protected $fillable = ['nama', 'email', 'alamat', 'telepon']; // sesuaikan field
}
