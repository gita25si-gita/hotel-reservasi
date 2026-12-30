<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

    public function show(User $user): View
    {
        $user->load(['bookings.room', 'pointHistories']);

        return view('admin.users.show', compact('user'));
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
}
