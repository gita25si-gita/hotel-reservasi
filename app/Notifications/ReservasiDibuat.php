<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReservasiDibuat extends Notification
{
    use Queueable;

    public function __construct(
        public readonly Booking $booking,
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

        $jumlahMalam = max(1, (int) $booking->jumlah_malam);
        $subtotalKamar = (int) $booking->harga_per_malam * $jumlahMalam;
        $checkIn = $booking->check_in?->translatedFormat('d M Y') ?? '-';
        $checkOut = $booking->check_out?->translatedFormat('d M Y') ?? '-';
        $batasBayar = $booking->batas_bayar?->translatedFormat('d M Y, H:i') . ' WIB';
        if (! $booking->batas_bayar) {
            $batasBayar = '-';
        }

        $detailRows = [
            'Kode Reservasi' => $booking->kode_reservasi,
            'Tipe Kamar' => $booking->room?->nama ?? '-',
            'Check-in' => $checkIn,
            'Check-out' => $checkOut,
            'Durasi' => "{$jumlahMalam} malam",
            'Tamu' => "{$booking->dewasa} dewasa" . ((int) $booking->anak > 0 ? ", {$booking->anak} anak" : ''),
        ];

        $priceRows = [
            [
                'label' => 'Kamar (' . ($booking->room?->nama ?? 'Kamar') . " × {$jumlahMalam} malam @ " . $formatRupiah((int) $booking->harga_per_malam) . ')',
                'nilai' => $formatRupiah($subtotalKamar),
            ],
        ];

        if ($booking->addons->isNotEmpty()) {
            foreach ($booking->addons as $addon) {
                $satuanInfo = $addon->satuan === 'per malam'
                    ? " × {$addon->jumlah} malam"
                    : '';
                $priceRows[] = [
                    'label' => "Fasilitas tambahan: {$addon->nama}{$satuanInfo}",
                    'nilai' => $formatRupiah((int) $addon->subtotal),
                ];
            }
        } else {
            $priceRows[] = [
                'label' => 'Fasilitas tambahan',
                'nilai' => $formatRupiah(0),
            ];
        }

        $priceRows[] = [
            'label' => 'Layanan antar jemput',
            'nilai' => $formatRupiah((int) $booking->biaya_antar_jemput),
        ];

        if ((int) $booking->potongan_poin > 0) {
            $priceRows[] = [
                'label' => 'Potongan poin Archata Reward',
                'nilai' => '- ' . $formatRupiah((int) $booking->potongan_poin),
                'color' => '#1e7e34',
            ];
        }

        $urlPembayaran = route('booking.pembayaran', ['kode' => $booking->kode_reservasi]);

        return (new MailMessage)
            ->subject("Bukti Pemesanan {$booking->kode_reservasi} — Hotel Archata")
            ->view('emails.archata-notification', [
                'judul' => 'Bukti Pemesanan Reservasi',
                'badgeLabel' => 'Menunggu pembayaran',
                'badgeBg' => '#e9ecef',
                'badgeColor' => '#3b4a45',
                'namaTamu' => $booking->nama_tamu,
                'paragraf' => [
                    "Terima kasih telah melakukan reservasi di Hotel Archata Pekanbaru. Pemesanan Anda dengan kode {$booking->kode_reservasi} telah berhasil kami catat.",
                    'Silakan selesaikan pembayaran dan unggah bukti transfer sebelum batas waktu pembayaran berakhir agar reservasi Anda tidak dibatalkan secara otomatis.',
                ],
                'detailRows' => $detailRows,
                'priceRows' => $priceRows,
                'totalPembayaran' => $formatRupiah((int) $booking->total),
                'infoBox' => [
                    'title' => 'Batas Waktu Pembayaran & Rekening Tujuan',
                    'bg' => '#fdf9f0',
                    'border' => '#c9a45c',
                    'titleColor' => '#14322b',
                    'lines' => [
                        "Bayar sebelum: {$batasBayar}",
                        'Bank Mandiri / BCA — 108-00-9876543-2 a.n. Hotel Archata Pekanbaru',
                    ],
                ],
                'ctaText' => 'Selesaikan Pembayaran',
                'ctaUrl' => $urlPembayaran,
            ]);
    }
}