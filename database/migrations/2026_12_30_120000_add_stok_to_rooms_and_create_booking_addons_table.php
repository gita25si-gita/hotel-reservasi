<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Jumlah unit per tipe kamar (dipakai untuk cegah pemesanan ganda & okupansi)
        if (! Schema::hasColumn('rooms', 'stok')) {
            Schema::table('rooms', function (Blueprint $table) {
                $table->unsignedInteger('stok')->default(5);
            });
        }

        // Fasilitas tambahan yang dipilih tamu pada satu reservasi (harga disimpan sebagai arsip)
        if (! Schema::hasTable('booking_addons')) {
            Schema::create('booking_addons', function (Blueprint $table) {
                $table->id();
                $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
                $table->foreignId('addon_id')->nullable()->constrained('addons')->nullOnDelete();
                $table->string('nama');
                $table->unsignedInteger('harga');
                $table->string('satuan', 20)->default('per malam');
                $table->unsignedInteger('jumlah')->default(1); // pengali: jumlah malam atau 1
                $table->unsignedInteger('subtotal');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_addons');

        if (Schema::hasColumn('rooms', 'stok')) {
            Schema::table('rooms', function (Blueprint $table) {
                $table->dropColumn('stok');
            });
        }
    }
};
