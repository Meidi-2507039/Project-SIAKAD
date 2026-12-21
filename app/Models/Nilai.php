<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $table = 'nilai';
    protected $fillable = ['krs_id','nilai_tugas','nilai_uts','nilai_uas','nilai_akhir','grade','is_published','updated_by'];

    public function krs() { return $this->belongsTo(Krs::class); }
}