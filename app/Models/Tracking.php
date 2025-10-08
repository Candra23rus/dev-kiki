<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tracking extends Model
{
    protected $fillable = ['kode_pengajuan','user_id','status','ket','tanggal','created_at','updated_at'];
}
