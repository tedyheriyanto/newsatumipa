<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;
    protected $table = 'peminjaman';
    protected $fillable = [
        'user_id',
        'tanggal_pinjam',
        'tanggal_harus_kembali',
        'keterangan_keperluan',
        'status',
        'surat_keterangan'
    ];

    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    public function detail()
    {
        return $this->belongsTo("App\Models\DetailPeminjaman", "id", "peminjaman_id");
    }
    
    public function detailnama()
    {
        return $this->hasOneThrough(Aset::class, DetailPeminjaman::class, 'peminjaman_id', 'asets.id', 'id', 'aset_id');
    }


}
