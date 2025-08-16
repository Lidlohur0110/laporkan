<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->dropForeign(['user_id']); // Hapus foreign key dulu
            $table->unsignedBigInteger('user_id')->nullable()->change(); // Jadikan nullable
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade'); // Tambahkan foreign key kembali
        });
    }

    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->unsignedBigInteger('user_id')->nullable(false)->change(); // Kembalikan ke non-nullable
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
};

