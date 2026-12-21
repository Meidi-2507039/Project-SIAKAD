<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'username','name','email','photo_profile','password','role','unit',
        'is_active','force_change_password','active_session_id','last_activity',
    ];

    protected $hidden = ['password','remember_token'];

    public function mahasiswa() { return $this->hasOne(Mahasiswa::class); }
    public function dosen() { return $this->hasOne(Dosen::class); }
    public function pegawai() { return $this->hasOne(Pegawai::class); }
}