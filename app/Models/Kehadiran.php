<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kehadiran extends Model
{
    protected $table = 'kehadiran';

    protected $fillable = [
        'siswa_id',
        'user_id',
        'tanggal',
        'status',
        'keterangan',
        'surat',
    ];

    // Supaya kolom tanggal dibaca sebagai objek tanggal (bisa di-format)
    protected $casts = [
        'tanggal' => 'date',
    ];

    // Satu catatan kehadiran milik satu siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    // Satu catatan kehadiran dicatat oleh satu user (guru)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}