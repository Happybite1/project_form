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
        Schema::create('needs', function (Blueprint $table) {
            $table->string('rumah')->primary();
            $table->string('alasan');
            $table->integer('kepuasan')->nullable();
            $table->string('informasi')->nullable();
            $table->string('rekomendasi')->nullable();
            $table->string('ya')->nullable();
            $table->string('tidak')->nullable();
            $table->integer('minat')->nullable();
            $table->string('alasan_investasi')->nullable();
            $table->string('alasan_properti')->nullable();
            $table->string('keinginan')->nullable();
            $table->integer('lokasi')->nullable();
            $table->integer('harga')->nullable();
            $table->integer('transportasi')->nullable();
            $table->integer('keamanan')->nullable();
            $table->integer('fasilitas')->nullable();
            $table->integer('investasi')->nullable();
            $table->integer('reputasi')->nullable();
            $table->integer('desain')->nullable();
            $table->integer('lingkungan')->nullable();
            $table->integer('legalitas')->nullable();
            $table->integer('lokasi_2')->nullable();
            $table->integer('harga_2')->nullable();
            $table->integer('transportasi_2')->nullable();
            $table->integer('keamanan_2')->nullable();
            $table->integer('fasilitas_2')->nullable();
            $table->integer('investasi_2')->nullable();
            $table->integer('reputasi_2')->nullable();
            $table->integer('desain_2')->nullable();
            $table->integer('lingkungan_2')->nullable();
            $table->integer('legalitas_2')->nullable();
            $table->integer('media')->nullable();
            $table->timestamps();
        });
    }
    
    /**
     * Reverse the migrations.
    */
    public function down(): void
    {
        Schema::dropIfExists('needs');
    }
};
