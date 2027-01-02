<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RoomController extends Controller
{
    private const FOLDER_FOTO = 'assets/img/kamar';

    /** Simpan foto ke public/assets/img/kamar dan kembalikan path relatifnya. */
    private function simpanFoto(UploadedFile $file, string $nama): string
    {
        File::ensureDirectoryExists(public_path(self::FOLDER_FOTO));

        $namaFile = Str::slug($nama) . '-' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path(self::FOLDER_FOTO), $namaFile);

        return self::FOLDER_FOTO . '/' . $namaFile;
    }

    /** Hapus file foto lama, hanya jika berada di folder foto kamar hasil unggahan admin. */
    private function hapusFoto(?string $path): void
    {
        if ($path && Str::startsWith($path, self::FOLDER_FOTO . '/') && File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }

    /** Samakan galeri (room_images urutan 1) dengan foto utama supaya halaman detail ikut berubah. */
    private function sinkronGaleri(Room $room): void
    {
        if (! $room->foto_utama) {
            return;
        }

        DB::table('room_images')->updateOrInsert(
            ['room_id' => $room->id, 'urutan' => 1],
            ['path' => $room->foto_utama, 'caption' => $room->nama, 'updated_at' => now(), 'created_at' => now()]
        );
    }

    private const ATURAN_FOTO = 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048';

    public function index(): View
    {
        $rooms = Room::withCount(['reviews as jumlah_ulasan' => fn ($q) => $q->where('is_hidden', false)])
            ->withAvg(['reviews as rating_rata' => fn ($q) => $q->where('is_hidden', false)], 'rating')
            ->latest()
            ->paginate(10);
        return view('admin.rooms.index', compact('rooms'));
    }

    public function create(): View
    {
        return view('admin.rooms.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'kapasitas' => 'required|string|max:100',
            'bed' => 'nullable|string|max:100',
            'bath' => 'nullable|string|max:100',
            'ukuran' => 'nullable|string|max:50',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'foto' => self::ATURAN_FOTO,
        ], [
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        $validated['slug'] = Str::slug($validated['nama']) . '-' . Str::random(4);

        unset($validated['foto']);
        if ($request->hasFile('foto')) {
            $validated['foto_utama'] = $this->simpanFoto($request->file('foto'), $validated['nama']);
        }

        $room = Room::create($validated);
        $this->sinkronGaleri($room);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Tipe kamar baru berhasil ditambahkan.');
    }

    public function edit(Room $room): View
    {
        return view('admin.rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'kapasitas' => 'required|string|max:100',
            'bed' => 'nullable|string|max:100',
            'bath' => 'nullable|string|max:100',
            'ukuran' => 'nullable|string|max:50',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'foto' => self::ATURAN_FOTO,
        ], [
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        unset($validated['foto']);
        if ($request->hasFile('foto')) {
            $fotoLama = $room->foto_utama;
            $validated['foto_utama'] = $this->simpanFoto($request->file('foto'), $validated['nama']);
            $this->hapusFoto($fotoLama);
        }

        $room->update($validated);
        $this->sinkronGaleri($room);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    /** Tutup kamar sementara (Perawatan) atau buka kembali (Aktif). */
    public function toggleStatus(Room $room): RedirectResponse
    {
        $room->update(['is_active' => ! $room->is_active]);

        return back()->with('success', $room->is_active
            ? "Kamar {$room->nama} diaktifkan kembali dan bisa dipesan."
            : "Kamar {$room->nama} masuk masa perawatan dan tidak bisa dipesan.");
    }

    public function destroy(Room $room): RedirectResponse
    {
        if ($room->bookings()->exists()) {
            return back()->with('error', "Kamar {$room->nama} sudah memiliki riwayat reservasi sehingga tidak dapat dihapus. Gunakan tombol Perawatan untuk menutupnya sementara.");
        }

        DB::transaction(function () use ($room) {
            $this->hapusFoto($room->foto_utama);
            DB::table('room_images')->where('room_id', $room->id)->delete();
            $room->delete();
        });

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Data kamar berhasil dihapus.');
    }
}
