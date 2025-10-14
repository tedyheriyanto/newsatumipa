<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPeminjaman extends Model
{
    use HasFactory;
    protected $table = 'detail_peminjaman';
    protected $fillable = ['aset_id', 'jumlah', 'peminjaman_id'];
    public function peminjaman()
    {
        return $this->hasMany('App\Models\Peminjaman','peminjaman_id');
    }
    public function aset()
    {
        return $this->belongsTo(Aset::class);
    }
    public function asetname()
    {
        return $this->belongsTo("App\Models\Aset", "aset_id", "nama_aset");
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
