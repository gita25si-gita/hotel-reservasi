<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 0A. Pastikan seluruh kolom tabel rooms tersedia di MySQL
        Schema::table('rooms', function (Blueprint $table) {
            if (! Schema::hasColumn('rooms', 'nama')) {
                $table->string('nama')->nullable();
                $table->string('slug')->unique()->nullable();
                $table->unsignedInteger('harga')->default(0);
                $table->string('bed')->nullable();
                $table->string('bath')->nullable();
                $table->string('ukuran')->nullable();
                $table->string('kapasitas')->nullable();
                $table->text('deskripsi')->nullable();
                $table->text('fasilitas')->nullable();
                $table->string('foto_utama')->nullable();
                $table->boolean('is_active')->default(true);
            }
        });

        // 0B. Pastikan seluruh kolom tabel bookings tersedia di MySQL
        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'kode_reservasi')) {
                $table->string('kode_reservasi')->unique()->nullable();
                $table->foreignId('user_id')->nullable();
                $table->foreignId('room_id')->nullable();
                $table->string('nama_tamu')->nullable();
                $table->string('email')->nullable();
                $table->string('no_hp', 25)->nullable();
                $table->date('check_in')->nullable();
                $table->date('check_out')->nullable();
                $table->unsignedInteger('jumlah_malam')->default(1);
                $table->unsignedInteger('dewasa')->default(2);
                $table->unsignedInteger('anak')->default(0);
                $table->unsignedInteger('harga_per_malam')->default(0);
                $table->unsignedInteger('biaya_antar_jemput')->default(0);
                $table->unsignedInteger('potongan_poin')->default(0);
                $table->unsignedInteger('total')->default(0);
                $table->string('status', 40)->default('Menunggu pembayaran');
                $table->string('bukti_bayar')->nullable();
                $table->text('permintaan')->nullable();
            }
        });

        // 1. Akun Admin & Tamu Utama
        User::updateOrCreate(
            ['email' => 'admin@archata.test'],
            [
                'name' => 'Administrator Archata',
                'password' => 'admin12345',
                'role' => 'admin',
                'poin' => 0,
                'email_verified_at' => now(),
            ]
        );

        $tamuUtama = User::updateOrCreate(
            ['email' => 'tamu@archata.test'],
            [
                'name' => 'Raden Aditya Pratama',
                'password' => 'tamu12345',
                'role' => 'tamu',
                'poin' => 500,
                'email_verified_at' => now(),
            ]
        );

        // 2. Data Tipe Kamar Archata (langsung via DB::table agar bebas error casting)
        $kamarList = [
            [
                'nama' => 'Archata Deluxe Garden',
                'slug' => 'archata-deluxe-garden',
                'harga' => 850000,
                'bed' => '1 King Bed',
                'bath' => '1 Rain Shower',
                'ukuran' => '36 m²',
                'kapasitas' => '2 Dewasa',
                'deskripsi' => 'Kamar elegan bernuansa tropis dengan pemandangan taman hijau yang tenang.',
                'fasilitas' => json_encode(['Wi-Fi Cepat', 'Smart TV 43"', 'AC', 'Sarapan 2 Orang', 'Pembuat Kopi & Teh']),
                'foto_utama' => 'assets/images/room-1.jpg',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Archata Executive Suite',
                'slug' => 'archata-executive-suite',
                'harga' => 1450000,
                'bed' => '1 Super King Bed',
                'bath' => '1 Bathtub & Shower',
                'ukuran' => '52 m²',
                'kapasitas' => '2 Dewasa, 1 Anak',
                'deskripsi' => 'Suite luas dengan ruang duduk terpisah, balkon pribadi, dan fasilitas premium.',
                'fasilitas' => json_encode(['Wi-Fi Cepat', 'Smart TV 55"', 'Bathtub', 'Balkon Pribadi', 'Sarapan 2 Orang', 'Mini Bar']),
                'foto_utama' => 'assets/images/room-2.jpg',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Archata Royal Family',
                'slug' => 'archata-royal-family',
                'harga' => 2100000,
                'bed' => '2 Queen Beds',
                'bath' => '2 Kamar Mandi',
                'ukuran' => '68 m²',
                'kapasitas' => '4 Dewasa',
                'deskripsi' => 'Pilihan ideal untuk liburan keluarga dengan dua tempat tidur besar dan ruang keluarga.',
                'fasilitas' => json_encode(['Wi-Fi Cepat', '2 Smart TV', 'Ruang Keluarga', 'Sarapan 4 Orang', 'Balkon Luas']),
                'foto_utama' => 'assets/images/room-3.jpg',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($kamarList as $item) {
            DB::table('rooms')->updateOrInsert(['nama' => $item['nama']], $item);
        }

        $rooms = Room::all();

        // 3. Data Reservasi Dummy untuk Dashboard & Pengujian Admin
        $statuses = ['Menunggu verifikasi', 'Terkonfirmasi', 'Selesai', 'Menunggu pembayaran', 'Ditolak'];

        for ($i = 1; $i <= 12; $i++) {
            $room = $rooms[($i - 1) % $rooms->count()];
            $malam = ($i % 3) + 1;
            $checkIn = now()->subDays(rand(0, 60));
            $checkOut = (clone $checkIn)->addDays($malam);
            $status = $statuses[($i - 1) % count($statuses)];

            Booking::updateOrCreate(
                ['kode_reservasi' => 'ARC-' . str_pad((string) $i, 4, '0', STR_PAD_LEFT)],
                [
                    'user_id' => $tamuUtama->id,
                    'room_id' => $room->id,
                    'nama_tamu' => $tamuUtama->name,
                    'email' => $tamuUtama->email,
                    'no_hp' => '08123456789' . ($i % 10),
                    'check_in' => $checkIn->toDateString(),
                    'check_out' => $checkOut->toDateString(),
                    'jumlah_malam' => $malam,
                    'dewasa' => 2,
                    'anak' => $i % 2,
                    'harga_per_malam' => $room->harga,
                    'biaya_antar_jemput' => 0,
                    'potongan_poin' => 0,
                    'total' => $room->harga * $malam,
                    'status' => $status,
                    'permintaan' => 'Kamar lantai atas jika tersedia',
                ]
            );
        }
    }
}