<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keranjang extends Model
{
    use HasFactory;
    protected $table = 'keranjang';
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
        return $this->belongsTo(User::class);
    }
}
