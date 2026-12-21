<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';
    protected $fillable = ['user_id','mata_kuliah_id','judul','isi','target_role'];

    public function user() { return $this->belongsTo(User::class); }
    public function mataKuliah() { return $this->belongsTo(MataKuliah::class); }
}