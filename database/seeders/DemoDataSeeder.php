<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data contoh untuk halaman admin (fasilitas tambahan, ulasan, laporan, pengguna).
 * Aman dijalankan berulang kali (idempoten).
 *
 *   php artisan db:seed --class=DemoDataSeeder
 *
 * Syarat: tabel rooms sudah terisi (jalankan DatabaseSeeder lebih dulu).
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $rooms = DB::table('rooms')->orderBy('id')->get();

        if ($rooms->isEmpty()) {
            $this->command?->error('Tabel rooms kosong. Jalankan dulu: php artisan db:seed');
            return;
        }

        // 1. Fasilitas tambahan
        $addons = [
            ['Sarapan Pagi', 'Sarapan prasmanan untuk satu orang', 75000, 'per malam'],
            ['Extra Bed', 'Tempat tidur tambahan di dalam kamar', 200000, 'per malam'],
            ['Dekorasi Kamar Romantis', 'Dekorasi bunga dan lilin untuk perayaan', 350000, 'sekali'],
            ['Late Check-out', 'Check-out hingga pukul 16.00', 150000, 'sekali'],
        ];
        foreach ($addons as [$nama, $deskripsi, $harga, $satuan]) {
            DB::table('addons')->updateOrInsert(
                ['nama' => $nama],
                ['deskripsi' => $deskripsi, 'harga' => $harga, 'satuan' => $satuan, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now]
            );
        }

        // 2. Resepsionis & tamu contoh
        $akun = [
            ['Resepsionis Archata', 'resepsionis@archata.test', 'resepsionis', 'resepsionis12345'],
            ['Siti Rahma', 'siti@archata.test', 'tamu', 'tamu12345'],
            ['Budi Santoso', 'budi@archata.test', 'tamu', 'tamu12345'],
            ['Dewi Lestari', 'dewi@archata.test', 'tamu', 'tamu12345'],
        ];
        foreach ($akun as [$name, $email, $role, $password]) {
            DB::table('users')->updateOrInsert(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => password_hash($password, PASSWORD_BCRYPT),
                    'role' => $role,
                    'email_verified_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
        $user = fn (string $email) => DB::table('users')->where('email', $email)->first();

        // 3. Reservasi selesai + ulasan
        //    [kode, email tamu, indeks kamar, hari lalu check-out, malam, rating, komentar, balasan, disembunyikan]
        $selesai = [
            ['ARC-0101', 'siti@archata.test', 0, 20, 2, 5, 'Kamarnya bersih dan pemandangan tamannya menenangkan. Staf sangat ramah.', 'Terima kasih Ibu Siti, kami tunggu kedatangan Anda kembali di Archata.', false],
            ['ARC-0102', 'budi@archata.test', 1, 15, 1, 4, 'Suite luas dan nyaman, hanya sarapan agak ramai di akhir pekan.', null, false],
            ['ARC-0103', 'dewi@archata.test', 2, 10, 3, 5, 'Cocok untuk liburan keluarga, anak-anak senang sekali.', null, false],
            ['ARC-0104', 'budi@archata.test', 0, 6, 1, 3, 'Lokasi bagus, tetapi AC kurang dingin saat malam.', 'Mohon maaf atas ketidaknyamanannya, AC kamar sudah kami periksa.', false],
            ['ARC-0105', 'siti@archata.test', 1, 3, 2, 1, 'Ulasan tidak pantas (contoh ulasan yang disembunyikan admin).', null, true],
        ];

        foreach ($selesai as [$kode, $email, $idxKamar, $hariLalu, $malam, $rating, $komentar, $balasan, $hidden]) {
            $tamu = $user($email);
            $room = $rooms[$idxKamar % $rooms->count()];
            $checkOut = now()->subDays($hariLalu);
            $checkIn = (clone $checkOut)->subDays($malam);
            $total = $room->harga * $malam;

            DB::table('bookings')->updateOrInsert(
                ['kode_reservasi' => $kode],
                [
                    'user_id' => $tamu->id, 'room_id' => $room->id,
                    'nama_tamu' => $tamu->name, 'email' => $tamu->email, 'no_hp' => '081234567800',
                    'check_in' => $checkIn->toDateString(), 'check_out' => $checkOut->toDateString(),
                    'jumlah_malam' => $malam, 'dewasa' => 2, 'anak' => 0,
                    'harga_per_malam' => $room->harga, 'biaya_antar_jemput' => 0, 'potongan_poin' => 0,
                    'total' => $total, 'status' => 'Selesai',
                    'created_at' => $checkIn->copy()->subDays(3), 'updated_at' => $now,
                ]
            );
            $booking = DB::table('bookings')->where('kode_reservasi', $kode)->first();

            DB::table('reviews')->updateOrInsert(
                ['booking_id' => $booking->id],
                [
                    'user_id' => $tamu->id, 'room_id' => $room->id, 'rating' => $rating, 'komentar' => $komentar,
                    'is_hidden' => $hidden ? 1 : 0, 'balasan' => $balasan, 'dibalas_at' => $balasan ? $now : null,
                    'created_at' => $checkOut, 'updated_at' => $now,
                ]
            );

            // Poin reward check-out (1 poin per Rp10.000), sekali per reservasi
            $poin = intdiv($total, 10000);
            $sudah = DB::table('point_histories')->where('booking_id', $booking->id)->where('tipe', 'masuk')->exists();
            if (! $sudah) {
                DB::table('point_histories')->insert([
                    'user_id' => $tamu->id, 'booking_id' => $booking->id, 'tipe' => 'masuk', 'poin' => $poin,
                    'keterangan' => "Check-out {$kode}", 'created_at' => $checkOut, 'updated_at' => $now,
                ]);
                DB::table('users')->where('id', $tamu->id)->increment('poin', $poin);
            }
        }

        // 4. Reservasi aktif untuk mencoba alur status di admin
        $siti = $user('siti@archata.test');
        $dewi = $user('dewi@archata.test');
        $aktif = [
            // menunggu verifikasi: ada bukti bayar, tinggal diverifikasi admin
            ['ARC-0201', $siti, 0, 7, 2, 'Menunggu verifikasi', 'ARC-6753_1797177727.png', null],
            // menunggu pembayaran: tamu belum membayar
            ['ARC-0202', $dewi, 2, 10, 1, 'Menunggu pembayaran', null, now()->addDay()],
            // terkonfirmasi: akan otomatis selesai setelah check-out
            ['ARC-0203', $siti, 1, 14, 2, 'Terkonfirmasi', 'ARC-6753_1797177727.png', null],
        ];
        foreach ($aktif as [$kode, $tamu, $idxKamar, $hariLagi, $malam, $status, $bukti, $batas]) {
            $room = $rooms[$idxKamar % $rooms->count()];
            $checkIn = now()->addDays($hariLagi);
            DB::table('bookings')->updateOrInsert(
                ['kode_reservasi' => $kode],
                [
                    'user_id' => $tamu->id, 'room_id' => $room->id,
                    'nama_tamu' => $tamu->name, 'email' => $tamu->email, 'no_hp' => '081234567811',
                    'check_in' => $checkIn->toDateString(), 'check_out' => (clone $checkIn)->addDays($malam)->toDateString(),
                    'jumlah_malam' => $malam, 'dewasa' => 2, 'anak' => 0,
                    'harga_per_malam' => $room->harga, 'biaya_antar_jemput' => 0, 'potongan_poin' => 0,
                    'total' => $room->harga * $malam, 'status' => $status, 'bukti_bayar' => $bukti, 'batas_bayar' => $batas,
                    'created_at' => $now, 'updated_at' => $now,
                ]
            );
        }

        $this->command?->info('Data contoh berhasil dibuat: 4 fasilitas, 4 akun, 5 ulasan, 3 reservasi aktif.');
    }
}
