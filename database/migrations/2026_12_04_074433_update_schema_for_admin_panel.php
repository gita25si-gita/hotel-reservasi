<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Konsep modul (P9 - Database Migration & Schema):
     * Menambahkan tabel galeri foto kamar (room_images) serta melengkapi kolom
     * pendukung fitur admin tanpa merusak struktur tabel sisi guest yang sudah berjalan.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'avatar')) {
                $table->string('avatar')->nullable()->after('poin');
            }
            if (! Schema::hasColumn('users', 'google_id')) {
                $table->string('google_id')->nullable()->unique()->after('avatar');
            }
        });

        Schema::table('rooms', function (Blueprint $table) {
            if (! Schema::hasColumn('rooms', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('foto_utama');
            }
        });

        if (! Schema::hasTable('room_images')) {
            Schema::create('room_images', function (Blueprint $table) {
                $table->id();
                $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
                $table->string('path');
                $table->string('caption')->nullable();
                $table->unsignedInteger('urutan')->default(0);
                $table->timestamps();
            });
        }

        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'antar_jemput')) {
                $table->boolean('antar_jemput')->default(false)->after('anak');
            }
            if (! Schema::hasColumn('bookings', 'batas_bayar')) {
                $table->timestamp('batas_bayar')->nullable()->after('permintaan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $cols = array_filter(['antar_jemput', 'batas_bayar'], fn ($c) => Schema::hasColumn('bookings', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });

        Schema::dropIfExists('room_images');

        Schema::table('rooms', function (Blueprint $table) {
            if (Schema::hasColumn('rooms', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            $cols = array_filter(['avatar', 'google_id'], fn ($c) => Schema::hasColumn('users', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};