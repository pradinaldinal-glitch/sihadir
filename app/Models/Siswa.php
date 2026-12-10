<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    protected $fillable = ['kelas_id', 'nis', 'nama', 'jenis_kelamin', 'alamat', 'foto'];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function kehadiran()
    {
        return $this->hasMany(Kehadiran::class);
    }
}