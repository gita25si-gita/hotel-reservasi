<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\PointHistory;
use App\Models\Review;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private const STATUS_SAH = ['Terkonfirmasi', 'Selesai'];

    public function index(Request $request)
    {
        return view('admin.reports.index', $this->buildReport($request));
    }

    /** Unduh laporan bulanan sebagai CSV (bisa dibuka di Excel). */
    public function export(Request $request): StreamedResponse
    {
        $data = $this->buildReport($request);
        $periode = $data['periode'];
        $filename = 'laporan-archata-' . $periode->format('Y-m') . '.csv';

        return response()->streamDownload(function () use ($data, $periode) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
            fputcsv($out, ['Laporan Hotel Archata', $periode->translatedFormat('F Y')]);
            fputcsv($out, []);
            fputcsv($out, ['Ringkasan']);
            fputcsv($out, ['Jumlah reservasi', $data['ringkasan']['reservasi']]);
            fputcsv($out, ['Pendapatan (Rp)', $data['ringkasan']['pendapatan']]);
            fputcsv($out, ['Okupansi (%)', $data['ringkasan']['okupansi']]);
            fputcsv($out, ['Layanan antar jemput', $data['ringkasan']['antar_jemput']]);
            fputcsv($out, ['Jumlah ulasan', $data['ringkasan']['ulasan']]);
            fputcsv($out, ['Rating rata-rata', $data['ringkasan']['rating']]);
            fputcsv($out, ['Poin dibagikan', $data['ringkasan']['poin_masuk']]);
            fputcsv($out, ['Poin ditukar', $data['ringkasan']['poin_keluar']]);
            fputcsv($out, []);
            fputcsv($out, ['Per tipe kamar']);
            fputcsv($out, ['Kamar', 'Reservasi', 'Malam terjual', 'Pendapatan (Rp)']);
            foreach ($data['perKamar'] as $r) {
                fputcsv($out, [$r['nama'], $r['reservasi'], $r['malam'], $r['pendapatan']]);
            }
            fputcsv($out, []);
            fputcsv($out, ['Daftar reservasi']);
            fputcsv($out, ['Kode', 'Tamu', 'Kamar', 'Check-in', 'Check-out', 'Malam', 'Total (Rp)', 'Status']);
            foreach ($data['bookings'] as $b) {
                fputcsv($out, [
                    $b->kode_reservasi, $b->nama_tamu, $b->room->nama ?? '-',
                    $b->check_in->format('d/m/Y'), $b->check_out->format('d/m/Y'),
                    $b->jumlah_malam, $b->total, $b->status,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function buildReport(Request $request): array
    {
        Booking::syncStatuses();

        $request->validate(['bulan' => ['nullable', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/']]);

        $periode = Carbon::createFromFormat('Y-m-d', ($request->input('bulan') ?: now()->format('Y-m')) . '-01')->startOfMonth();
        $awal = $periode->copy()->startOfMonth();
        $akhir = $periode->copy()->endOfMonth();

        // Reservasi yang check-in-nya jatuh pada bulan terpilih
        $bookings = Booking::with(['room', 'user'])
            ->whereBetween('check_in', [$awal->toDateString(), $akhir->toDateString()])
            ->orderBy('check_in')
            ->get();

        $sah = $bookings->whereIn('status', self::STATUS_SAH);

        // Okupansi = malam terjual / (unit kamar x jumlah hari)
        $hasStok = Schema::hasColumn('rooms', 'stok');
        $unitKamar = $hasStok
            ? max(1, (int) Room::sum('stok'))
            : max(1, Room::count());
        $malamTerjual = (int) $sah->sum('jumlah_malam');
        $okupansi = round(min(100, $malamTerjual / ($unitKamar * $periode->daysInMonth) * 100), 1);

        $ulasanBulan = Review::visible()->whereBetween('created_at', [$awal, $akhir]);
        $poin = PointHistory::whereBetween('created_at', [$awal, $akhir]);

        $ringkasan = [
            'reservasi' => $bookings->count(),
            'pendapatan' => (int) $sah->sum('total'),
            'okupansi' => $okupansi,
            'antar_jemput' => $bookings->filter(fn ($b) => (int) $b->biaya_antar_jemput > 0)->count(),
            'ulasan' => (clone $ulasanBulan)->count(),
            'rating' => round((float) (clone $ulasanBulan)->avg('rating'), 1),
            'poin_masuk' => (int) (clone $poin)->where('tipe', 'masuk')->sum('poin'),
            'poin_keluar' => (int) (clone $poin)->where('tipe', 'keluar')->sum('poin'),
        ];

        $perKamar = Room::orderBy('nama')->get()->map(function ($room) use ($bookings) {
            $b = $bookings->where('room_id', $room->id);
            $sahKamar = $b->whereIn('status', self::STATUS_SAH);

            return [
                'nama' => $room->nama,
                'reservasi' => $b->count(),
                'malam' => (int) $sahKamar->sum('jumlah_malam'),
                'pendapatan' => (int) $sahKamar->sum('total'),
            ];
        });

        $perStatus = $bookings->groupBy('status')->map->count();

        return compact('periode', 'ringkasan', 'perKamar', 'perStatus', 'bookings');
    }
}
