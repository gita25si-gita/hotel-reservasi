<?php

namespace Tests\Feature;

use App\Models\Addon;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use App\Notifications\ReservasiDibuat;
use App\Notifications\StatusReservasiBerubah;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use RuntimeException;
use Tests\TestCase;

class BookingNotificationTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'tamu', string $email = 'siti@archata.test', int $poin = 500): User
    {
        return User::create([
            'name' => $role === 'admin' ? 'Admin Archata' : 'Siti Rahma',
            'email' => $email,
            'password' => 'password123',
            'role' => $role,
            'poin' => $poin,
        ]);
    }

    private function createRoom(): Room
    {
        return Room::create([
            'nama' => 'Archata Deluxe Garden',
            'slug' => 'archata-deluxe-garden',
            'harga' => 850000,
            'bed' => '1 King Bed',
            'bath' => '1 Rain Shower',
            'ukuran' => '36 m²',
            'kapasitas' => '2 Dewasa',
            'deskripsi' => 'Kamar elegan bernuansa tropis.',
            'fasilitas' => json_encode(['Wi-Fi Cepat', 'AC']),
            'foto_utama' => 'assets/img/room-1.jpg',
            'is_active' => true,
        ]);
    }

    private function createBooking(User $user, Room $room, array $overrides = []): Booking
    {
        return Booking::create(array_merge([
            'kode_reservasi' => 'ARC-7777',
            'user_id' => $user->id,
            'room_id' => $room->id,
            'nama_tamu' => $user->name,
            'email' => $user->email,
            'no_hp' => '081234567890',
            'check_in' => now()->addDays(2)->toDateString(),
            'check_out' => now()->addDays(4)->toDateString(),
            'jumlah_malam' => 2,
            'dewasa' => 2,
            'anak' => 0,
            'harga_per_malam' => $room->harga,
            'biaya_antar_jemput' => 150000,
            'antar_jemput' => true,
            'potongan_poin' => 50000,
            'total' => 1800000,
            'status' => 'Menunggu pembayaran',
            'batas_bayar' => now()->addHours(2),
        ], $overrides));
    }

    public function test_store_booking_sends_reservasi_dibuat_notification_with_price_breakdown(): void
    {
        Notification::fake();

        $user = $this->createUser('tamu', 'siti@archata.test', 500);
        $room = $this->createRoom();
        $addon = Addon::create([
            'nama' => 'Sarapan Tambahan',
            'harga' => 100000,
            'satuan' => 'per malam',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('booking.store'), [
            'nama_tamu' => 'Siti Rahma',
            'email' => 'siti@archata.test',
            'no_hp' => '081234567890',
            'check_in' => now()->addDays(2)->toDateString(),
            'check_out' => now()->addDays(4)->toDateString(),
            'kamar' => $room->nama,
            'dewasa' => 2,
            'anak' => 1,
            'addons' => [$addon->id],
            'antar_jemput' => '1',
            'tukar_poin' => '1',
        ]);

        $booking = Booking::firstOrFail();
        $response->assertRedirect(route('booking.pembayaran', ['kode' => $booking->kode_reservasi]));

        Notification::assertSentTo(
            $user,
            ReservasiDibuat::class,
            function (ReservasiDibuat $notification) use ($user, $booking) {
                $mail = $notification->toMail($user);
                $html = view($mail->view, $mail->viewData)->render();

                return str_contains($mail->subject, $booking->kode_reservasi)
                    && str_contains($html, $booking->kode_reservasi)
                    && str_contains($html, 'Archata Deluxe Garden')
                    && str_contains($html, 'Sarapan Tambahan')
                    && str_contains($html, 'Layanan antar jemput')
                    && str_contains($html, 'Potongan poin Archata Reward')
                    && str_contains($html, '2.000.000')
                    && str_contains($html, 'Batas Waktu Pembayaran');
            }
        );
    }

    public function test_store_pembayaran_sends_menunggu_verifikasi_notification(): void
    {
        Notification::fake();

        $user = $this->createUser();
        $room = $this->createRoom();
        $booking = $this->createBooking($user, $room);

        $file = UploadedFile::fake()->create('bukti.jpg', 100, 'image/jpeg');

        $response = $this->actingAs($user)->post(route('booking.pembayaran.store'), [
            'kode' => $booking->kode_reservasi,
            'bukti_pembayaran' => $file,
        ]);

        $response->assertRedirect(route('booking.riwayat'));
        $this->assertSame('Menunggu verifikasi', $booking->fresh()->status);

        // Bersihkan file dummy hasil upload
        $uploadedPath = public_path('assets/bukti_bayar/' . $booking->fresh()->bukti_bayar);
        if (file_exists($uploadedPath)) {
            @unlink($uploadedPath);
        }

        Notification::assertSentTo(
            $user,
            StatusReservasiBerubah::class,
            fn (StatusReservasiBerubah $n) => $n->statusBaru === 'Menunggu verifikasi'
        );
    }

    public function test_admin_verifikasi_sends_terkonfirmasi_and_ditolak_with_reupload_link(): void
    {
        Notification::fake();

        $admin = $this->createUser('admin', 'admin@archata.test', 0);
        $tamu = $this->createUser('tamu', 'siti@archata.test', 500);
        $room = $this->createRoom();

        $bookingTerima = $this->createBooking($tamu, $room, [
            'kode_reservasi' => 'ARC-8001',
            'status' => 'Menunggu verifikasi',
        ]);
        $bookingTolak = $this->createBooking($tamu, $room, [
            'kode_reservasi' => 'ARC-8002',
            'status' => 'Menunggu verifikasi',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.bookings.verifikasi', $bookingTerima), ['aksi' => 'terima'])
            ->assertRedirect();

        $this->actingAs($admin)
            ->patch(route('admin.bookings.verifikasi', $bookingTolak), ['aksi' => 'tolak'])
            ->assertRedirect();

        Notification::assertSentTo(
            $tamu,
            StatusReservasiBerubah::class,
            fn (StatusReservasiBerubah $n) => $n->booking->id === $bookingTerima->id && $n->statusBaru === 'Terkonfirmasi'
        );

        Notification::assertSentTo(
            $tamu,
            StatusReservasiBerubah::class,
            function (StatusReservasiBerubah $n) use ($tamu, $bookingTolak) {
                $mail = $n->toMail($tamu);
                $html = view($mail->view, $mail->viewData)->render();
                $expectedUrl = route('booking.pembayaran', ['kode' => $bookingTolak->kode_reservasi]);

                return $n->booking->id === $bookingTolak->id
                    && $n->statusBaru === 'Ditolak'
                    && str_contains($html, $expectedUrl)
                    && str_contains($html, 'Unggah Ulang Bukti Pembayaran');
            }
        );
    }

    public function test_sync_statuses_sends_dibatalkan_and_selesai_once_without_duplicates(): void
    {
        Notification::fake();

        $tamu = $this->createUser();
        $room = $this->createRoom();

        $expired = $this->createBooking($tamu, $room, [
            'kode_reservasi' => 'ARC-9001',
            'status' => 'Menunggu pembayaran',
            'batas_bayar' => now()->subMinutes(10),
        ]);

        $done = $this->createBooking($tamu, $room, [
            'kode_reservasi' => 'ARC-9002',
            'status' => 'Terkonfirmasi',
            'check_in' => now()->subDays(3)->toDateString(),
            'check_out' => now()->subDay()->toDateString(),
        ]);

        // Panggil berulang kali
        Booking::syncStatuses();
        Booking::syncStatuses();
        Booking::syncStatuses();

        $this->assertSame('Dibatalkan', $expired->fresh()->status);
        $this->assertSame('Selesai', $done->fresh()->status);

        Notification::assertSentToTimes($tamu, StatusReservasiBerubah::class, 2);

        Notification::assertSentTo(
            $tamu,
            StatusReservasiBerubah::class,
            fn (StatusReservasiBerubah $n) => $n->booking->id === $expired->id && $n->statusBaru === 'Dibatalkan'
        );

        Notification::assertSentTo(
            $tamu,
            StatusReservasiBerubah::class,
            fn (StatusReservasiBerubah $n) => $n->booking->id === $done->id && $n->statusBaru === 'Selesai'
        );
    }

    public function test_notification_falls_back_to_booking_email_when_user_is_null(): void
    {
        Notification::fake();

        $room = $this->createRoom();
        $booking = Booking::create([
            'kode_reservasi' => 'ARC-9100',
            'user_id' => null,
            'room_id' => $room->id,
            'nama_tamu' => 'Tamu Tanpa Akun',
            'email' => 'tamu.luar@example.com',
            'no_hp' => '081200001111',
            'check_in' => now()->addDays(1)->toDateString(),
            'check_out' => now()->addDays(2)->toDateString(),
            'jumlah_malam' => 1,
            'dewasa' => 2,
            'anak' => 0,
            'harga_per_malam' => $room->harga,
            'biaya_antar_jemput' => 0,
            'potongan_poin' => 0,
            'total' => $room->harga,
            'status' => 'Menunggu pembayaran',
            'batas_bayar' => now()->addHours(2),
        ]);

        $booking->kirimNotifikasiDibuat();

        Notification::assertSentOnDemand(
            ReservasiDibuat::class,
            fn (ReservasiDibuat $n, array $channels, AnonymousNotifiable $notifiable) => $notifiable->routes['mail'] === 'tamu.luar@example.com'
        );
    }

    public function test_mail_failure_does_not_break_admin_verification_and_logs_warning(): void
    {
        Log::shouldReceive('warning')
            ->once()
            ->withArgs(fn (string $message) => str_contains($message, 'Gagal mengirim email'));

        Notification::shouldReceive('send')
            ->andThrow(new RuntimeException('SMTP connection refused'));

        $admin = $this->createUser('admin', 'admin@archata.test', 0);
        $tamu = $this->createUser('tamu', 'siti@archata.test', 500);
        $room = $this->createRoom();
        $booking = $this->createBooking($tamu, $room, [
            'kode_reservasi' => 'ARC-9200',
            'status' => 'Menunggu verifikasi',
        ]);

        $response = $this->actingAs($admin)
            ->patch(route('admin.bookings.verifikasi', $booking), ['aksi' => 'terima']);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertSame('Terkonfirmasi', $booking->fresh()->status);
    }
}