<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aktivitas extends Model
{
    protected $fillable = ['user_id', 'jenis', 'deskripsi', 'halaman', 'waktu_aktivitas'];

    protected $casts = ['waktu_aktivitas' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
