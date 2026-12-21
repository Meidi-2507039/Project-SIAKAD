<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembayaranUkt extends Model
{
    protected $table = 'pembayaran_ukt';
    protected $fillable = [
        'mahasiswa_id', 'semester', 'tahun_akademik',
        'nominal', 'status', 'tanggal_bayar', 'verified_by',
        'bukti_bayar', 'catatan_verifikasi',
    ];

    public function mahasiswa() { return $this->belongsTo(Mahasiswa::class); }
    public function verifier()  { return $this->belongsTo(User::class, 'verified_by'); }
}