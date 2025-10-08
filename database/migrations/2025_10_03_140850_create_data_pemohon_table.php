<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('data_pemohon', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pengajuan');
            $table->string('user_id');
            $table->string('kab');
            $table->string('jenis_usulan');
            $table->string('objek');
            $table->string('penyebab');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_pemohon');
    }
};
