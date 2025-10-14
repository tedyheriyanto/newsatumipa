<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;
    protected $table = 'jadwal';
    protected $fillable = ['nama_makul','jam_mulai','jam_selesai','hari','ruangan_id'];


    public function detailnama()
    {
        return $this->hasOneThrough(Aset::class, DetailPeminjaman::class, 'peminjaman_id', 'asets.id', 'id', 'aset_id');
    }
    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class);
    }
    public function peminjaman()
    {
        return $this->hasOneThrough(
            Ruangan::class,
            PeminjamanRuangan::class,
            'ruangan_id',
            'peminjaman_ruangan.id',
            'id',
            'id');
    }
}
