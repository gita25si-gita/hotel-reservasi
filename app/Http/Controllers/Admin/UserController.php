<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::withCount('bookings')->latest();

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        if ($request->filled('role')) {
            $query->where('role', $request->string('role'));
        }

        $users = $query->paginate(10)->withQueryString();

        $rekap = [
            'admin' => User::where('role', 'admin')->count(),
            'resepsionis' => User::where('role', 'resepsionis')->count(),
            'tamu' => User::where('role', 'tamu')->count(),
        ];

        return view('admin.users.index', compact('users', 'rekap'));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['email_verified_at'] = now();

        User::create($data); // password di-hash otomatis oleh cast "hashed" pada model

        return redirect()->route('admin.users.index')
            ->with('success', "Pengguna {$data['name']} berhasil ditambahkan.");
    }

    public function show(User $user): View
    {
        $user->load(['bookings.room', 'pointHistories']);

        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', [
            'user' => $user,
            'isSelf' => $user->id === auth()->id(),
        ]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        // Admin tidak dapat mengubah peran akunnya sendiri
        if ($user->id === auth()->id()) {
            unset($data['role']);
        }
        // Kata sandi kosong = tidak diubah
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', "Data pengguna {$user->name} berhasil diperbarui.");
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => 'required|in:admin,resepsionis,tamu',
        ]);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat mengubah peran akun Anda sendiri.');
        }

        $user->update(['role' => $validated['role']]);

        return back()->with('success', "Peran {$user->name} diubah menjadi {$validated['role']}.");
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->bookings()->exists()) {
            return back()->with('error', "{$user->name} memiliki riwayat reservasi sehingga tidak dapat dihapus. Ubah peran atau biarkan akun tetap ada.");
        }

        DB::transaction(function () use ($user) {
            $user->pointHistories()->delete();
            $user->delete();
        });

        return redirect()->route('admin.users.index')
            ->with('success', "Pengguna {$user->name} berhasil dihapus.");
    }
}
