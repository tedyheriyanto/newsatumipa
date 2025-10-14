<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    use HasFactory;
    protected $table = 'pengumuman';
    protected $fillable = [
        'judul_pengumuman',
        'isi_pengumuman',
        'user_id',
        'prodi_id',
        'lampiran'
    ];
    public function setCategoryAttribute($value)
    {
        $this->attributes['lampiran'] = json_encode($value);
    }

    public function getCategoryAttribute($value)
    {
        return $this->attributes['lampiran'] = json_decode($value);
    }
}
