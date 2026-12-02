<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('pages.home');
    }

    public function layanan(): View
    {
        return view('pages.layanan');
    }

    public function reward(): View
    {
        $user = Auth::user();

        if ($user) {
            $saldoPoin = (int) $user->poin;
            $nilaiPotongan = intdiv($saldoPoin, 500) * 50000;
            $riwayatPoin = $user->pointHistories()
                ->take(10)
                ->get()
                ->map(fn ($item) => [
                    'keterangan' => $item->keterangan,
                    'tanggal' => $item->created_at->translatedFormat('d M Y, H:i'),
                    'tipe' => $item->tipe,
                    'poin' => $item->poin,
                ])
                ->toArray();
        } else {
            $saldoPoin = 0;
            $nilaiPotongan = 0;
            $riwayatPoin = [];
        }

        return view('pages.reward', compact('saldoPoin', 'nilaiPotongan', 'riwayatPoin'));
    }
}