<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presensi extends Model
{
    protected $table = 'presensi';
    protected $fillable = ['krs_id','pertemuan_ke','tanggal','status','keterangan'];

    public function krs() { return $this->belongsTo(Krs::class); }
}