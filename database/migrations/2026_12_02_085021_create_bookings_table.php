<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('kode_reservasi')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('room_id')->constrained('rooms')->restrictOnDelete();
            $table->string('nama_tamu');
            $table->string('email');
            $table->string('no_hp', 25);
            $table->date('check_in');
            $table->date('check_out');
            $table->unsignedInteger('jumlah_malam')->default(1);
            $table->unsignedInteger('dewasa')->default(2);
            $table->unsignedInteger('anak')->default(0);
            $table->unsignedInteger('harga_per_malam');
            $table->unsignedInteger('biaya_antar_jemput')->default(0);
            $table->unsignedInteger('potongan_poin')->default(0);
            $table->unsignedInteger('total');
            $table->string('status', 40)->default('Menunggu pembayaran');
            $table->string('bukti_bayar')->nullable();
            $table->text('permintaan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};