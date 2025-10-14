<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekamBimbingan extends Model
{
    use HasFactory;
    protected $table = 'rekam_bimbingan';
    protected $fillable =[
        'mahasiswa_id',
        'dosen_pembimbing_1_id',
        'dosen_pembimbing_2_id',
        'uraian_kemajuan_ta',
        'pengerjaan_selanjutnya'
    ];

    public function dosen_pembimbing_1()
    {
        return $this->belongsTo(Dosen::class, 'dosen_pembimbing_1_id');
    }

    public function dosen_pembimbing_2()
    {
        return $this->belongsTo(Dosen::class, 'dosen_pembimbing_2_id');
    }
}
