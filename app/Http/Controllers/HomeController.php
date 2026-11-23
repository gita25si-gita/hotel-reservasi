<?php
namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    private function getDataKamar()
    {
        return [
            'standard' => [
                'slug'           => 'standard',
                'kategori'       => 'KAMAR TWIN',
                'nama'           => 'Standard',
                'harga'          => 850000,
                'img'            => 'room-1.jpg',
                'luas'           => '28 m²',
                'kasur'          => '2 Twin Bed',
                'kapasitas'      => '2 Tamu',
                'bath'           => '1 Kamar Mandi',
                'rating'         => 4.6,
                'jumlah_ulasan'  => 2,
                'desc_singkat'   => 'Kamar nyaman dengan dua tempat tidur dan pemandangan taman.',
                'desc_lengkap'   => 'Kenyamanan hangat untuk istirahat maupun perjalanan bisnis di Pekanbaru. Dilengkapi pencahayaan alami menghadap taman hotel, dua tempat tidur terpisah dengan linen lembut, serta area kerja fungsional.',
                'fasilitas'      => ['AC', 'Wi-Fi Cepat', 'Smart TV', 'Meja Kerja', 'Kamar Mandi Dalam', 'Pembuat Kopi & Teh'],
                'tanggal_terisi' => [5, 6, 14, 15, 22],
                'ulasan'         => [
                    [
                        'nama'     => 'Rizky Ramadhan',
                        'tanggal'  => '18 Okt 2026',
                        'rating'   => 5,
                        'komentar' => 'Kamar bersih, pemandangan taman asri, dan proses check-in sangat cepat.',
                        'balasan'  => 'Terima kasih Bapak Rizky telah menginap di Hotel Archata. Kami nantikan kunjungan berikutnya.',
                    ],
                    [
                        'nama'     => 'Siti Aisyah',
                        'tanggal'  => '02 Nov 2026',
                        'rating'   => 4,
                        'komentar' => 'Nyaman untuk menginap berdua, Wi-Fi kencang dan staf ramah.',
                        'balasan'  => null,
                    ],
                ],
            ],
            'deluxe'   => [
                'slug'           => 'deluxe',
                'kategori'       => 'KAMAR DELUXE',
                'nama'           => 'Deluxe',
                'harga'          => 1250000,
                'img'            => 'room-2.jpg',
                'luas'           => '36 m²',
                'kasur'          => '1 King Bed',
                'kapasitas'      => '2 Tamu',
                'bath'           => '1 Kamar Mandi',
                'rating'         => 4.5,
                'jumlah_ulasan'  => 2,
                'desc_singkat'   => 'Ruang kerja yang luas dan kenyamanan premium untuk perjalanan Anda.',
                'desc_lengkap'   => 'Keanggunan klasik dalam suasana yang hangat. Beristirahat di antara sentuhan kayu jati, linen lembut, dan ruang kerja luas yang dirancang khusus untuk kenyamanan premium selama di Pekanbaru.',
                'fasilitas'      => ['AC', 'Wi-Fi Cepat', 'Smart TV 43"', 'Meja Kerja Luas', 'Kamar Mandi Dalam', 'Mini Bar', 'Sofa Santai'],
                'tanggal_terisi' => [8, 9, 12, 13, 21, 27],
                'ulasan'         => [
                    [
                        'nama'     => 'Aditya Pratama',
                        'tanggal'  => '28 Okt 2026',
                        'rating'   => 5,
                        'komentar' => 'Kamar luas dan tenang, interior kayu jatinya terasa mewah. Sangat direkomendasikan!',
                        'balasan'  => 'Terima kasih atas ulasan hangatnya Bapak Aditya. Senang mengetahui Anda menikmati suasana Kamar Deluxe kami.',
                    ],
                    [
                        'nama'     => 'Nadia Putri',
                        'tanggal'  => '01 Nov 2026',
                        'rating'   => 4,
                        'komentar' => 'Kamar bersih dan suasananya tenang. Staf sangat ramah, sarapannya juga beragam. Kami pasti kembali menginap di Archata.',
                        'balasan'  => 'Terima kasih Ibu Nadia, sampai jumpa kembali di Hotel Archata Pekanbaru.',
                    ],
                ],
            ],
            'suite'    => [
                'slug'           => 'suite',
                'kategori'       => 'SUITE EKSEKUTIF',
                'nama'           => 'Suite',
                'harga'          => 2800000,
                'img'            => 'room-3.jpg',
                'luas'           => '58 m²',
                'kasur'          => '1 Super King Bed',
                'kapasitas'      => '4 Tamu',
                'bath'           => '2 Kamar Mandi',
                'rating'         => 4.9,
                'jumlah_ulasan'  => 2,
                'desc_singkat'   => 'Ruang tamu pribadi dan kenyamanan mewah untuk liburan spesial.',
                'desc_lengkap'   => 'Pengalaman menginap eksklusif dengan ruang tamu pribadi terpisah, panorama kota Pekanbaru, bathtub mewah, serta akses prioritas ke seluruh fasilitas kesehatan dan restoran Hotel Archata.',
                'fasilitas'      => ['AC Sentral', 'Wi-Fi Prioritas', 'Smart TV 55"', 'Ruang Tamu Pribadi', 'Bathtub & Rain Shower', 'Mini Bar Lengkap', 'Akses Lounge'],
                'tanggal_terisi' => [3, 4, 18, 19, 25],
                'ulasan'         => [
                    [
                        'nama'     => 'Hendra Wijaya',
                        'tanggal'  => '15 Okt 2026',
                        'rating'   => 5,
                        'komentar' => 'Suite terbaik di Pekanbaru! Ruang tamunya sangat lega untuk keluarga dan pelayanannya kelas satu.',
                        'balasan'  => 'Terima kasih Bapak Hendra telah mempercayakan momen istimewa keluarga Anda bersama Hotel Archata.',
                    ],
                    [
                        'nama'     => 'Clarissa Tan',
                        'tanggal'  => '05 Nov 2026',
                        'rating'   => 5,
                        'komentar' => 'Fasilitas lengkap, bathtub bersih, dan pemandangan malam dari kamar sangat indah.',
                        'balasan'  => null,
                    ],
                ],
            ],
        ];
    }

    public function index()
    {
        return view('home');
    }

    public function kamar()
    {
        $rooms = $this->getDataKamar();
        return view('pages.room', compact('rooms'));
    }

    public function detailKamar($slug)
    {
        $rooms = $this->getDataKamar();
        $room  = $rooms[strtolower($slug)] ?? abort(404);

        return view('pages.room-detail', compact('room'));
    }

    public function booking()
    {
        return view('pages.booking');
    }

    public function storeBooking(Request $request)
    {
        $request->validate([
            'nama_tamu' => 'required|string|max:100',
            'email'     => 'required|email',
            'no_hp'     => 'required|string|max:20',
            'check_in'  => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'kamar'     => 'required|string',
        ]);

        $hargaKamarList = [
            'Standard' => 850000,
            'Deluxe'   => 1250000,
            'Suite'    => 2800000,
        ];

        $hargaPerMalam = $hargaKamarList[$request->kamar] ?? 850000;
        $jumlahMalam   = Carbon::parse($request->check_in)->diffInDays(Carbon::parse($request->check_out));
        $subtotalKamar = $hargaPerMalam * $jumlahMalam;

        $biayaAntarJemput = $request->has('antar_jemput') ? 150000 : 0;
        $potonganPoin     = $request->has('tukar_poin') ? 50000 : 0;
        $totalBayar       = ($subtotalKamar + $biayaAntarJemput) - $potonganPoin;

        $dataBooking = [
            'kode_reservasi'     => 'ARC-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT),
            'nama_tamu'          => $request->nama_tamu,
            'email'              => $request->email,
            'no_hp'              => $request->no_hp,
            'check_in'           => $request->check_in,
            'check_out'          => $request->check_out,
            'jumlah_malam'       => $jumlahMalam,
            'dewasa'             => $request->dewasa ?? 2,
            'anak'               => $request->anak ?? 0,
            'kamar'              => $request->kamar,
            'harga_per_malam'    => $hargaPerMalam,
            'subtotal_kamar'     => $subtotalKamar,
            'antar_jemput'       => $request->has('antar_jemput'),
            'arah_jemput'        => $request->arah_jemput,
            'waktu_jemput'       => $request->waktu_jemput,
            'no_penerbangan'     => $request->no_penerbangan,
            'biaya_antar_jemput' => $biayaAntarJemput,
            'potongan_poin'      => $potonganPoin,
            'total_bayar'        => $totalBayar,
            'permintaan'         => $request->permintaan,
            'batas_bayar'        => Carbon::now()->addHours(2)->format('d M Y, H:i'),
            'status_reservasi'   => 'Menunggu pembayaran',
            'bukti_bayar'        => null,
        ];

        session(['data_booking' => $dataBooking]);

        return redirect()->route('booking.pembayaran');
    }

    public function pembayaran()
    {
        $booking = session('data_booking');
        if (! $booking) {
            return redirect()->route('booking');
        }
        return view('pages.pembayaran', compact('booking'));
    }

    public function storePembayaran(Request $request)
    {
        $booking = session('data_booking');
        if (! $booking) {
            return redirect()->route('booking');
        }

        $request->validate([
            'bukti_pembayaran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'bukti_pembayaran.required' => 'Silakan pilih file bukti transfer terlebih dahulu.',
            'bukti_pembayaran.mimes'    => 'Format file harus JPG, PNG, atau PDF.',
        ]);

        $file     = $request->file('bukti_pembayaran');
        $namaFile = $booking['kode_reservasi'] . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('assets/bukti_bayar'), $namaFile);

        $booking['bukti_bayar']      = $namaFile;
        $booking['status_reservasi'] = 'Menunggu verifikasi';
        session(['data_booking' => $booking]);

        return redirect()->route('booking.riwayat')->with('sukses', 'Bukti pembayaran berhasil dikirim! Pesanan Anda sedang menunggu verifikasi admin.');
    }

    public function riwayatBooking()
    {
        $booking = session('data_booking');
        if (! $booking) {
            return redirect()->route('booking');
        }
        return view('pages.riwayat-reservasi', compact('booking'));
    }
    public function reward()
    {
        $booking = session('data_booking');

        $riwayatPoin = [
            [
                'keterangan' => 'Bonus pendaftaran akun baru',
                'tanggal'    => '01 Okt 2026',
                'tipe'       => 'masuk',
                'poin'       => 500,
            ],
            [
                'keterangan' => 'Ditukar pada ARC-0002',
                'tanggal'    => '12 Okt 2026',
                'tipe'       => 'keluar',
                'poin'       => 500,
            ],
            [
                'keterangan' => 'Check-out ARC-0003 (Transaksi Rp 1.200.000)',
                'tanggal'    => '20 Okt 2026',
                'tipe'       => 'masuk',
                'poin'       => 120,
            ],
            [
                'keterangan' => 'Check-out ARC-0005 (Transaksi Rp 3.800.000)',
                'tanggal'    => '04 Nov 2026',
                'tipe'       => 'masuk',
                'poin'       => 380,
            ],
        ];

        $saldoPoin = 500;

        // Jika di pemesanan terakhir tamu menukar 500 poin, tampilkan di riwayat
        if ($booking && ($booking['potongan_poin'] ?? 0) > 0) {
            array_unshift($riwayatPoin, [
                'keterangan' => 'Ditukar pada ' . $booking['kode_reservasi'],
                'tanggal'    => now()->format('d M Y'),
                'tipe'       => 'keluar',
                'poin'       => 500,
            ]);
            $saldoPoin = max(0, $saldoPoin - 500);
        }

        $nilaiPotongan = floor($saldoPoin / 500) * 50000;

        return view('pages.reward', compact('saldoPoin', 'nilaiPotongan', 'riwayatPoin'));
    }
  public function layanan()
    {
        $layananList = [
            [
                'id'        => 'ballroom',
                'kategori'  => 'ACARA & PERTEMUAN',
                'nama'      => 'Grand Ballroom Archata',
                'img'       => 'about-4.jpg',
                'ikon'      => 'fa-glass-cheers',
                'jam'       => 'Sesuai Jadwal Reservasi Acara',
                'lokasi'    => 'Lantai 2, Sayap Timur Hotel Archata',
                'deskripsi' => 'Ruang pertemuan dan perjamuan megah berkapasitas hingga 400 tamu yang dirancang untuk pernikahan eksklusif, konferensi bisnis, seminar nasional, maupun gala dinner. Dilengkapi tata cahaya hangat, sistem akustik modern, serta tim penyelenggara acara profesional.',
                'sorotan'   => ['Kapasitas hingga 400 Tamu', 'Sistem Audio Visual & Proyektor HD', 'Layanan Katering & Dekorasi Fleksibel'],
            ],
            [
                'id'        => 'restoran',
                'kategori'  => 'KULINER ARCHATA',
                'nama'      => 'Archata Dining & Restoran',
                'img'       => 'about-2.jpg',
                'ikon'      => 'fa-utensils',
                'jam'       => '06.00 – 23.00 WIB (Sarapan, Makan Siang & Malam)',
                'lokasi'    => 'Lantai Dasar, Menghadap Taman Utama',
                'deskripsi' => 'Menghadirkan pengalaman bersantap istimewa dengan perpaduan cita rasa otentik kuliner Melayu Riau dan hidangan internasional pilihan. Setiap sajian diracik oleh juru masak berpengalaman menggunakan bahan-bahan segar berkualitas tinggi dalam suasana ruang makan yang tenang dan elegan.',
                'sorotan'   => ['Prasmanan Sarapan & Menu À La Carte', 'Hidangan Khas Riau & Internasional', 'Tersedia Layanan Antar ke Kamar (Room Service)'],
            ],
            [
                'id'        => 'spa',
                'kategori'  => 'RELAKSASI & KEBUGARAN',
                'nama'      => 'Archata Spa & Kebugaran',
                'img'       => 'about-3.jpg',
                'ikon'      => 'fa-spa',
                'jam'       => '08.00 – 22.00 WIB',
                'lokasi'    => 'Lantai 3, Zona Tenang Archata',
                'deskripsi' => 'Tempat peristirahatan terbaik untuk memulihkan kesegaran tubuh dan ketenangan pikiran setelah beraktivitas di Pekanbaru. Nikmati perawatan pijat aromaterapi tradisional, lulur rempah alami, ruang sauna, serta area kebugaran modern dengan suasana privat yang menenangkan.',
                'sorotan'   => ['Pijat Aromaterapi & Refleksi Tradisional', 'Ruang Perawatan Privat & Sauna', 'Peralatan Kebugaran Modern'],
            ],
            [
                'id'        => 'kolam-renang',
                'kategori'  => 'REKREASI OUTDOOR',
                'nama'      => 'Kolam Renang Taman Tropis',
                'img'       => 'about-1.jpg',
                'ikon'      => 'fa-swimmer',
                'jam'       => '06.00 – 21.00 WIB',
                'lokasi'    => 'Area Taman Terbuka, Lantai Dasar',
                'deskripsi' => 'Berenang santai di kolam renang luar ruangan yang dikelilingi lanskap taman tropis yang asri. Dilengkapi area kolam terpisah untuk anak-anak, kursi santai tepi kolam yang nyaman, handuk segar, serta sajian minuman ringan dari pool bar.',
                'sorotan'   => ['Kolam Dewasa & Kolam Anak Terpisah', 'Kursi Santai & Handuk Gratis bagi Tamu', 'Pool Bar dengan Minuman Segar'],
            ],
        ];

        return view('pages.layanan', compact('layananList'));
    }
}
