<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ParameterPenilaian extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'parameter_penilaian';
    protected $fillable = [
        'tahapan_ta',
        'indikator',
        'persentase',
        'prodi_id',
    ];
    protected $casts = [
        'parameter_penilaian_ids' => 'integer',
    ];
    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'prodi_id');
    }
}
