<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PassingGrade extends Model
{
    use HasFactory;
    protected $table = 'passing_grade';
    protected $fillable = [
        'prodi_id',
        'tahapan_ta',
        'nilai'
    ];
    public function prodi(): BelongsTo
    {
        return $this->belongsTo(Prodi::class, 'prodi_id');
    }
}
