<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PmbPendaftar extends Model
{
    protected $table = 'pmb_pendaftar';
    protected $fillable = ['no_pendaftaran','nama_lengkap','nik','email','prodi_pilihan','status_seleksi','nim_generated'];
}