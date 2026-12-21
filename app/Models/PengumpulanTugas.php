<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengumpulanTugas extends Model
{
    protected $table = 'pengumpulan_tugas';
    protected $fillable = ['tugas_id','mahasiswa_id','file_path','file_hash','nilai','feedback'];

    public function tugas() { return $this->belongsTo(Tugas::class); }
    public function mahasiswa() { return $this->belongsTo(Mahasiswa::class); }
}