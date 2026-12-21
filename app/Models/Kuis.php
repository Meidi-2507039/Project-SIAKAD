<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kuis extends Model
{
    protected $table = 'kuis';
    protected $fillable = ['mata_kuliah_id','judul','deskripsi','durasi_menit','is_active'];

    public function mataKuliah() { return $this->belongsTo(MataKuliah::class); }
    public function soal() { return $this->hasMany(SoalKuis::class); }
    public function hasil() { return $this->hasMany(HasilKuis::class); }
}