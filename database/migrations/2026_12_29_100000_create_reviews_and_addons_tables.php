<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('reviews')) {
            Schema::create('reviews', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
                // Satu ulasan untuk setiap reservasi yang sudah selesai
                $table->foreignId('booking_id')->nullable()->unique()->constrained('bookings')->nullOnDelete();
                $table->unsignedTinyInteger('rating'); // 1 - 5
                $table->text('komentar')->nullable();
                $table->boolean('is_hidden')->default(false);
                $table->text('balasan')->nullable();
                $table->timestamp('dibalas_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('addons')) {
            Schema::create('addons', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->text('deskripsi')->nullable();
                $table->unsignedInteger('harga')->default(0);
                $table->string('satuan', 20)->default('per malam'); // per malam / sekali
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('addons');
        Schema::dropIfExists('reviews');
    }
};
