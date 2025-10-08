<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataPemohon extends Model
{
     protected $table = 'data_pemohons';
    protected $fillable = ['kode_pengajuan','user_id','kab','jenis_usulan','objek','penyebab'];

    public function akhir_masas()
    {
        return $this->hasOne(AkhirMasa::class, 'kode_pengajuan', 'kode_pengajuan');
    }

    public function meninggal()
    {
        return $this->hasOne(Meninggal::class, 'kode_pengajuan', 'kode_pengajuan');
    }

    public function mengundurkan()
    {
        return $this->hasOne(Mengundurkan::class, 'kode_pengajuan', 'kode_pengajuan');
    }


public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'id');
    }
}