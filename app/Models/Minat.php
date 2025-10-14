<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Minat extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'bidang_minat';
    protected $fillable = [
        'minat',
        'prodi_id',
    ];
    public function prodi(): BelongsTo
    {
        return $this->belongsTo(Prodi::class, 'prodi_id');
    }
}
