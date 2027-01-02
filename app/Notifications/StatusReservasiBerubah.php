<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StatusReservasiBerubah extends Notification
{
    use Queueable;

    public function __construct(
        public readonly Booking $booking,
        public readonly string $statusBaru,
        public readonly ?string $statusSebelumnya = null,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $booking = $this->booking->loadMissing(['room', 'addons']);

        $formatRupiah = fn (int $nominal): string => 'Rp ' . number_format($nominal, 0, ',', '.');
        $checkIn = $booking->check_in?->translatedFormat('d M Y') ?? '-';
        $checkOut = $booking->check_out?->translatedFormat('d M Y') ?? '-';
        $poinReward = intdiv((int) $booking->total, 10000);

        $detailRows = [
            'Kode Reservasi' => $booking->kode_reservasi,
            'Status Terbaru' => $this->statusBaru,
            'Tipe Kamar' => $booking->room?->nama ?? '-',
            'Check-in' => $checkIn,
            'Check-out' => $checkOut,
            'Total Pembayaran' => $formatRupiah((int) $booking->total),
        ];

        $konten = match ($this->statusBaru) {
            'Menunggu verifikasi' => [
                'subject' => "Bukti Pembayaran Diterima ({$booking->kode_reservasi}) — Hotel Archata",
                'judul' => 'Bukti Pembayaran Sedang Diverifikasi',
                'badgeBg' => '#fff3cd',
                'badgeColor' => '#856404',
                'paragraf' => [
                    "Kami telah menerima bukti pembayaran Anda untuk reservasi {$booking->kode_reservasi}.",
                    'Tim admin Hotel Archata akan segera memverifikasi pembayaran Anda. Kami akan mengirimkan email pemberitahuan begitu status reservasi diperbarui.',
                ],
                'infoBox' => null,
                'ctaText' => 'Lihat Riwayat Reservasi',
                'ctaUrl' => route('booking.riwayat'),
            ],
            'Terkonfirmasi' => [
                'subject' => "Reservasi Terkonfirmasi ({$booking->kode_reservasi}) — Hotel Archata",
                'judul' => 'Reservasi Anda Telah Terkonfirmasi',
                'badgeBg' => '#d1e7dd',
                'badgeColor' => '#0f5132',
                'paragraf' => [
                    "Pembayaran Anda untuk reservasi {$booking->kode_reservasi} telah diverifikasi dan disetujui.",
                    'Kamar pilihan Anda telah terkonfirmasi. Kami menantikan kedatangan Anda di Hotel Archata Pekanbaru.',
                ],
                'infoBox' => [
                    'title' => 'Informasi Check-in',
                    'bg' => '#f0f7f4',
                    'border' => '#14322b',
                    'titleColor' => '#14322b',
                    'lines' => [
                        "Tunjukkan kode reservasi {$booking->kode_reservasi} kepada resepsionis saat check-in.",
                        "Tanggal check-in: {$checkIn} | Check-out: {$checkOut}",
                    ],
                ],
                'ctaText' => 'Lihat Detail di Riwayat',
                'ctaUrl' => route('booking.riwayat'),
            ],
            'Ditolak' => [
                'subject' => "Bukti Pembayaran Ditolak ({$booking->kode_reservasi}) — Hotel Archata",
                'judul' => 'Bukti Pembayaran Perlu Diunggah Ulang',
                'badgeBg' => '#f8d7da',
                'badgeColor' => '#842029',
                'paragraf' => [
                    "Mohon maaf, bukti pembayaran Anda untuk reservasi {$booking->kode_reservasi} belum dapat kami setujui.",
                    'Silakan pastikan nominal transfer sesuai total pembayaran dan file bukti transfer terlihat jelas (JPG, PNG, atau PDF maks. 2MB), lalu unggah ulang melalui tautan di bawah ini.',
                ],
                'infoBox' => [
                    'title' => 'Tindakan Diperlukan',
                    'bg' => '#fdf2f2',
                    'border' => '#dc3545',
                    'titleColor' => '#842029',
                    'lines' => [
                        'Status reservasi saat ini: Ditolak',
                        'Silakan unggah ulang bukti pembayaran yang benar agar admin dapat memverifikasi kembali.',
                    ],
                ],
                'ctaText' => 'Unggah Ulang Bukti Pembayaran',
                'ctaUrl' => route('booking.pembayaran', ['kode' => $booking->kode_reservasi]),
            ],
            'Selesai' => [
                'subject' => "Terima Kasih Telah Menginap ({$booking->kode_reservasi}) — Hotel Archata",
                'judul' => 'Reservasi Selesai',
                'badgeBg' => '#e8e0cf',
                'badgeColor' => '#14322b',
                'paragraf' => [
                    "Masa menginap Anda untuk reservasi {$booking->kode_reservasi} telah selesai. Terima kasih telah memilih Hotel Archata Pekanbaru.",
                    $poinReward > 0
                        ? "Sebagai apresiasi, Anda mendapatkan {$poinReward} poin Archata Reward yang dapat ditukarkan dengan potongan harga pada reservasi berikutnya (500 poin = Rp 50.000)."
                        : 'Kami berharap pengalaman menginap Anda menyenangkan dan menantikan kunjungan Anda berikutnya.',
                ],
                'infoBox' => null,
                'ctaText' => 'Lihat Riwayat & Poin Reward',
                'ctaUrl' => route('booking.riwayat'),
            ],
            'Dibatalkan' => [
                'subject' => "Reservasi Dibatalkan ({$booking->kode_reservasi}) — Hotel Archata",
                'judul' => 'Reservasi Dibatalkan Otomatis',
                'badgeBg' => '#f8d7da',
                'badgeColor' => '#842029',
                'paragraf' => [
                    "Reservasi Anda dengan kode {$booking->kode_reservasi} telah dibatalkan secara otomatis karena melewati batas waktu pembayaran selama 2 jam.",
                    'Jika Anda masih berencana menginap di Hotel Archata Pekanbaru, silakan buat reservasi baru melalui situs kami.',
                ],
                'infoBox' => null,
                'ctaText' => 'Pesan Kamar Kembali',
                'ctaUrl' => route('booking'),
            ],
            default => [
                'subject' => "Pembaruan Status Reservasi ({$booking->kode_reservasi}) — Hotel Archata",
                'judul' => 'Status Reservasi Diperbarui',
                'badgeBg' => '#e9ecef',
                'badgeColor' => '#3b4a45',
                'paragraf' => [
                    "Status reservasi Anda dengan kode {$booking->kode_reservasi} telah diperbarui menjadi {$this->statusBaru}.",
                ],
                'infoBox' => null,
                'ctaText' => 'Lihat Riwayat Reservasi',
                'ctaUrl' => route('booking.riwayat'),
            ],
        };

        return (new MailMessage)
            ->subject($konten['subject'])
            ->view('emails.archata-notification', [
                'judul' => $konten['judul'],
                'badgeLabel' => $this->statusBaru,
                'badgeBg' => $konten['badgeBg'],
                'badgeColor' => $konten['badgeColor'],
                'namaTamu' => $booking->nama_tamu,
                'paragraf' => $konten['paragraf'],
                'detailRows' => $detailRows,
                'priceRows' => [],
                'totalPembayaran' => null,
                'infoBox' => $konten['infoBox'],
                'ctaText' => $konten['ctaText'],
                'ctaUrl' => $konten['ctaUrl'],
            ]);
    }
}