<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laboratorium extends Model
{
    use HasFactory;
    protected $table = 'laboratorium';
    protected $guarded = [];
    public function aset()
    {
        return $this->hasMany('App\Models\Aset','nama_aset');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function kalab()
    {
        return $this->belongsTo(Dosen::class);
    }
    public function prodi()
    {
        return $this->belongsTo(Prodi::class);
    }


}
