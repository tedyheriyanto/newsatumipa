<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TugasAkhir extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'tugas_akhir';
    protected $fillable = [
        'mahasiswa_id',
        'prodi_id',
        'judul',
        'bidang_minat_id',
        'status',
        'abstrak',
        'dosen_pembimbing_1_id',
        'dosen_pembimbing_2_id',
        'dosen_penguji_1_id',
        'dosen_penguji_2_id',
        'lampiran',
        'alasan_penolakan',
        'verification_at'
    ];

    public function setCategoryAttribute($value)
    {
        $this->attributes['lampiran'] = json_encode($value);
    }

    public function getCategoryAttribute($value)
    {
        return $this->attributes['lampiran'] = json_decode($value);
    }
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id', 'id');
    }

    //relasi ke prodi
    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'prodi_id', 'id');
    }
    //relasi ke bidang minat
    public function bidang_minat()
    {
        return $this->belongsTo(Minat::class, 'bidang_minat_id')->withTrashed();;
    }
    //relasi ke dosen pembimbing 1
    public function dosen_pembimbing_1()
    {
        return $this->belongsTo(Dosen::class, 'dosen_pembimbing_1_id');
    }
    //relasi ke dosen pembimbing 2
    public function dosen_pembimbing_2()
    {
        return $this->belongsTo(Dosen::class, 'dosen_pembimbing_2_id');
    }

    public function dosen_penguji_1()
    {
        return $this->belongsTo(Dosen::class, 'dosen_penguji_1_id');
    }

    public function dosen_penguji_2()
    {
        return $this->belongsTo(Dosen::class, 'dosen_penguji_2_id');
    }
}
