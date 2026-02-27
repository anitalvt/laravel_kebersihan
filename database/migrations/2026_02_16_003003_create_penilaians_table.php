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
    Schema::create('penilaians', function (Blueprint $table) {
        $table->id();
        // Pastikan tabel 'kelas' sudah dibuat di migrasi sebelumnya
        $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
        // Tambahkan user_id
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->integer('rate');
        $table->string('status');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaians');
    }
};
