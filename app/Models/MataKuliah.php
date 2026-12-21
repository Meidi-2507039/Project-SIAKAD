<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    protected $table = 'mata_kuliah';
    protected $fillable = ['kode_mk','nama_mk','sks','semester','prodi','jenis_kelas','dosen_id'];

    public function dosen() { return $this->belongsTo(Dosen::class); }
    public function krs() { return $this->hasMany(Krs::class); }
    public function jadwal() { return $this->hasMany(Jadwal::class); }
    public function materi() { return $this->hasMany(Materi::class); }
    public function tugas() { return $this->hasMany(Tugas::class); }
    public function kuis() { return $this->hasMany(Kuis::class); }
    public function pengumuman() { return $this->hasMany(Pengumuman::class); }
}