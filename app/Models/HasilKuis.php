<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilKuis extends Model
{
    protected $table = 'hasil_kuis';
    public $timestamps = false;
    protected $fillable = ['kuis_id','mahasiswa_id','skor','jawaban_json'];

    public function kuis() { return $this->belongsTo(Kuis::class); }
    public function mahasiswa() { return $this->belongsTo(Mahasiswa::class); }
}