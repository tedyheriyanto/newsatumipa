<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;



class Prodi extends Model
{
    use HasFactory;
    protected $table = 'prodi';
    protected $guarded = [];


    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
    
    public function jurusan(): BelongsTo
    {
        return $this->belongsTo(Jurusan::class,'id_jurusan');
    }
}
