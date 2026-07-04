<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keluarga extends Model
{
    protected $table = 'keluarga';

    protected $fillable = ['no_kk', 'kepala_keluarga', 'alamat'];

    public function penduduks()
    {
        return $this->hasMany(Penduduk::class);
    }
}
