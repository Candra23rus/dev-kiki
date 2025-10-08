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
        Schema::create('mengundurkan', function (Blueprint $table) {
            $table->id();
             $table->string('kode_pengajuan');
            $table->string('dokumen1');
            $table->string('dokumen2');
            $table->string('dokumen3');
            $table->string('dokumen4');
            $table->string('dokumen5');
            $table->string('dokumen6');
            $table->string('dokumen7');
            $table->string('dokumen8');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mengundurkan');
    }
};
