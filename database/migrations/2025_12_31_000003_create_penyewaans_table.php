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
        Schema::create('penyewaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('sepeda_id')->constrained('sepedas')->onDelete('cascade');
            $table->dateTime('tanggal_penyewaan');
            $table->dateTime('tanggal_pengembalian')->nullable();
            $table->decimal('harga_per_hari', 10, 2);
            $table->integer('jumlah_hari')->nullable();
            $table->decimal('total_bayar', 10, 2)->nullable();
            $table->enum('status', ['sedang_disewa', 'sudah_dikembalikan'])->default('sedang_disewa');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penyewaans');
    }
};
