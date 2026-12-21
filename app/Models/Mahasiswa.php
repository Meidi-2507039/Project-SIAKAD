<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';
    protected $fillable = [
        'user_id','nim','nik','prodi','jurusan','angkatan','kelas','status_akademik','ipk',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function krs() { return $this->hasMany(Krs::class); }
    public function ukt() { return $this->hasMany(PembayaranUkt::class); }
    public function pengumpulanTugas() { return $this->hasMany(PengumpulanTugas::class); }
}