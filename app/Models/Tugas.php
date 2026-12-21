<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $table = 'tugas';
    protected $fillable = ['mata_kuliah_id','judul','instruksi','deadline'];

    public function mataKuliah() { return $this->belongsTo(MataKuliah::class); }
    public function pengumpulan() { return $this->hasMany(PengumpulanTugas::class); }
}