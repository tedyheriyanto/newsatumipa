<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SeminarSidang extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'seminar_sidang';
    protected $fillable = [
        'tugas_akhir_id',
        'prodi_id',
        'mahasiswa_id',
        'tahapan_ta',
        'status_pendaftaran',
        'tanggal_pelaksanaan',
        'jam_pelaksanaan',
        'tempat_pelaksanaan',
        'file_dokumen_ta',
        'file_lampiran',
        'total_nilai_pembimbing_1',
        'total_nilai_pembimbing_2',
        'total_nilai_penguji_1',
        'total_nilai_penguji_2',
        'catatan_ta_pembimbing_1',
        'catatan_ta_pembimbing_2',
        'catatan_ta_penguji_1',
        'catatan_ta_penguji_2',
        'total_nilai_akhir',
        'status_kelulusan',
        'alasan_penolakan',
        'verification_at'
    ];

    public function setCategoryAttributeDokumen($value)
    {
        $this->attributes['file_dokumen_ta'] = json_encode($value);
    }

    public function getCategoryAttributeDokumen($value)
    {
        return $this->attributes['file_dokumen_ta'] = json_decode($value);
    }

    public function setCategoryAttributeLampiran($value)
    {
        $this->attributes['file_lampiran'] = json_encode($value);
    }

    public function getCategoryAttributeLampiran($value)
    {
        return $this->attributes['file_lampiran'] = json_decode($value);
    }
    public function tugasAkhir(): BelongsTo
    {
        return $this->belongsTo(TugasAkhir::class, 'tugas_akhir_id', 'id')->withTrashed();
    }
    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'prodi_id');
    }
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }
}
