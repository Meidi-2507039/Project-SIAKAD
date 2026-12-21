<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwal';
    protected $fillable = ['mata_kuliah_id','hari','jam_mulai','jam_selesai','ruang','tahun_akademik'];

    public function mataKuliah() { return $this->belongsTo(MataKuliah::class); }
}