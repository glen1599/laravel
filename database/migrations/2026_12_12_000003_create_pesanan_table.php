<?php
// Migrasi tabel pesanan laundry, terhubung ke pelanggan dan layanan dengan foreign key

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('layanan_id')->constrained('layanan')->restrictOnDelete();
            $table->decimal('berat_kg', 5, 2);
            $table->unsignedInteger('total_harga');
            $table->string('catatan', 500)->nullable();
            $table->string('status', 20)->default('Diterima')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
