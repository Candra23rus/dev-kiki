<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mengundurkan extends Model
{
     protected $table = 'mengundurkan';
    protected $fillable = ['kode_pengajuan', 'dokumen1', 'dokumen2', 'dokumen3', 'dokumen4', 'dokumen5', 'dokumen6', 'dokumen7', 'dokumen8'];
}
