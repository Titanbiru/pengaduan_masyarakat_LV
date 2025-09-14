<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Petugas extends Authenticatable
{
    protected $table = 'tb_petugas';
    protected $primaryKey = 'id_petugas'; // Sesuaikan dengan primary key
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['nama_petugas', 'username', 'password', 'telp', 'nik', 'level'];
    protected $hidden = ['password', 'remember_token'];
}