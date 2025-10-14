<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    use HasFactory;
    protected $table = 'pengembalian';
    protected $fillable = ['user_id', 'tanggal_pengembalian', 'status', 'keadaan_barang', 'users_id', 'peminjaman_id'];
}
