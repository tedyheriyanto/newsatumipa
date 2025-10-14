<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Penilaian extends Model
{

    use HasFactory;
    protected $table = 'penilaian';
    protected $fillable = [
        'seminar_sidang_id',
        'dosen_id',
        'prodi_id',
        'mahasiswa_id',
        'parameter_penilaian_id',
        'nilai',
        'terbobot'
    ];
    //relasi seminar_sidang
    public function seminarSidang()
    {
        return $this->belongsTo(SeminarSidang::class, 'seminar_sidang_id');
    }
    //relasi dosen
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }
    //relasi prodi
    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'prodi_id');
    }
    //relasi mahasiswa
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }
    //relasi parameter penilaian
    public function parameterPenilaian()
    {
        return $this->belongsTo(ParameterPenilaian::class, 'parameter_penilaian_id')->withTrashed();
    }
}
