<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tanggapan extends Model
{
    protected $table = 'tb_tanggapan';
    protected $primaryKey = 'id_tanggapan';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id_tanggapan', 'id_pengaduan', 'nik', 'tanggapan', 'tgl_tanggapan'];
    public $timestamps = true;

    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class, 'id_pengaduan', 'id_pengaduan');
    }

    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'nik', 'nik'); // Relasi ke tb_petugas
    }
}