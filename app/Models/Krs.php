<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Krs extends Model
{
    protected $table = 'krs';
    protected $fillable = ['mahasiswa_id','mata_kuliah_id','tahun_akademik','semester_tempuh','status'];

    public function mahasiswa() { return $this->belongsTo(Mahasiswa::class); }
    public function mataKuliah() { return $this->belongsTo(MataKuliah::class); }
    public function nilai() { return $this->hasOne(Nilai::class); }
    public function presensi() { return $this->hasMany(Presensi::class); }
}