<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    protected $table = 'materi';
    protected $fillable = ['mata_kuliah_id','judul','deskripsi','file_path','file_hash'];

    public function mataKuliah() { return $this->belongsTo(MataKuliah::class); }
    public function krs() { return $this->belongsTo(Krs::class); }
}