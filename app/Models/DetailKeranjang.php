<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailKeranjang extends Model
{
    use HasFactory;
    protected $table = 'detail_keranjang';
    protected $fillable = ['aset_id', 'jumlah', 'keranjang_id'];
    public function keranjang()
    {
        return $this->belongsTo(Keranjang::class);
    }
    public function aset()
    {
        return $this->belongsTo(Aset::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
