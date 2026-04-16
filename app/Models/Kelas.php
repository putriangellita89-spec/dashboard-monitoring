<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $fillable = ['dosen_id', 'nama_kelas', 'mata_kuliah', 'semester', 'tahun_ajaran'];

    public function dosen()
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }
}
