<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $fillable = [
        'user_id',
        'nama_kelas',
        'tingkat',
        'tahun_ajaran',
    ];

    // Relasi: satu kelas dimiliki satu user (guru)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: satu kelas punya banyak siswa
    public function siswa()
    {
        return $this->hasMany(Siswa::class);
    }
}