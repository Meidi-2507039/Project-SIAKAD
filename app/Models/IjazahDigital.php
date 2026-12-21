<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IjazahDigital extends Model
{
    protected $table = 'ijazah_digital';
    protected $fillable = ['mahasiswa_id','nomor_pin','file_ijazah','hash_dokumen','status_verifikasi'];
}