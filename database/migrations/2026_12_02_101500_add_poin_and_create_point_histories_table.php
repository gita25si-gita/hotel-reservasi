<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {$table->unsignedInteger('poin')->default(0)->after('role');
        });

        Schema::create('point_histories', function (Blueprint $table) {$table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();$table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete();
            $table->enum('tipe', ['masuk', 'keluar']);$table->unsignedInteger('poin');
            $table->string('keterangan');$table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('point_histories');

        Schema::table('users', function (Blueprint $table) {$table->dropColumn('poin');
        });
    }
};