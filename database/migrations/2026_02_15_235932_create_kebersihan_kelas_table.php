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
        Schema::create('kebersihan_kelas', function (Blueprint $table) {
    $table->id();
    $table->string('item_kebersihan'); // Contoh: Papan Tulis, Lantai, Jendela
    $table->enum('status', ['Bersih', 'Kotor', 'Perlu Tindakan']);
    $table->string('petugas'); // Nama siswa yang piket
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kebersihan_kelas');
    }
};
