<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aset extends Model
{
    use HasFactory;
    protected $table = 'aset';
    protected $fillable = [
        'laboratorium_id',
        'kategori_id',
        'nama_aset',
        'jumlah_aset',
        'status',
        'foto',
        'deskripsi'
    ];

    public function laboratorium()
    {
        return $this->belongsTo('App\Models\Laboratorium');
    }
    public function kategori()
    {
        return $this->belongsTo('App\Models\KategoriAset');
    }
    public function peminjaman()
    {
        return $this->hasMany('App\Models\Peminjaman','nama_aset');
    }
}
