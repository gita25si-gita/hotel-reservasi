<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Addon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AddonController extends Controller
{
    private function rules(): array
    {
        return [
            'nama' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:255',
            'harga' => 'required|integer|min:0',
            'satuan' => 'required|in:per malam,sekali',
        ];
    }

    public function index(): View
    {
        $addons = Addon::orderBy('nama')->get();

        return view('admin.addons.index', compact('addons'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['is_active'] = true;

        Addon::create($data);

        return back()->with('success', 'Fasilitas tambahan berhasil ditambahkan.');
    }

    public function update(Request $request, Addon $addon): RedirectResponse
    {
        $addon->update($request->validate($this->rules()));

        return back()->with('success', 'Fasilitas tambahan berhasil diperbarui.');
    }

    public function toggle(Addon $addon): RedirectResponse
    {
        $addon->update(['is_active' => ! $addon->is_active]);

        return back()->with('success', $addon->is_active
            ? "{$addon->nama} diaktifkan dan bisa dipilih tamu."
            : "{$addon->nama} dinonaktifkan.");
    }

    public function destroy(Addon $addon): RedirectResponse
    {
        $addon->delete();

        return back()->with('success', 'Fasilitas tambahan berhasil dihapus.');
    }
}
