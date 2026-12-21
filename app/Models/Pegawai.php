<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawai';
    protected $fillable = ['user_id','nip','unit_kerja','jabatan'];

    public function user() { return $this->belongsTo(User::class); }
}