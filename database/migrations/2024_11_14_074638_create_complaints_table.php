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
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama_aduan')->nullable();
            $table->string('alamat')->nullable();
            $table->enum('jenis_aduan',['public','privat'])->nullable();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade')->nullable();
            $table->enum('status',['terkirim','proses','ditolak','selesai'])->default('terkirim')->nullable();
            $table->string('bukti')->nullable();
            $table->string('no_hp')->nullable();
            $table->string('nama_sesuai_ktp')->nullable();
            $table->string('email')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
