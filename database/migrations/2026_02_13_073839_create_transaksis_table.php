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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kendaraan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tarif_id')->constrained()->cascadeOnDelete();
            $table->foreignId('area_id')->constrained('area_parkings');
            $table->foreignId('user_id')->constrained(); // petugas
            
            $table->dateTime('waktu_masuk');
            $table->dateTime('waktu_keluar')->nullable();
            
            $table->integer('durasi_jam')->nullable();
            $table->decimal('biaya_total',10,0)->nullable();
            
            $table->enum('status',['masuk','keluar'])->default('masuk');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
