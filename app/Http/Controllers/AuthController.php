<?php

namespace App\Http\Controllers;

use App\Models\PointHistory;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirectResponse;
use Throwable;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (Auth::user()->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }

            return redirect()->intended(route('home'))
                ->with('sukses', 'Berhasil masuk ke sistem! Selamat datang, ' . Auth::user()->name . '.');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

   public function register(Request $request): RedirectResponse
    {
        // ---> LETAKKAN DI SINI (menggantikan $validated = $request->validate(...) yang lama)
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar, silakan langsung masuk.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok dengan kata sandi.',
        ]);

        // Setelah validasi di atas, lanjut ke penyimpanan database:
        $user = DB::transaction(function () use ($validated) {
            $newUser = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'tamu',
                'poin' => 500,
            ]);

            PointHistory::create([
                'user_id' => $newUser->id,
                'tipe' => 'masuk',
                'poin' => 500,
                'keterangan' => 'Bonus pendaftaran akun baru Archata Reward',
            ]);

            return $newUser;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')
            ->with('sukses', 'Pendaftaran berhasil! Anda mendapatkan bonus 500 Poin Reward.');
    }

    public function redirectToGoogle(): SymfonyRedirectResponse|RedirectResponse
    {
        if (blank(config('services.google.client_id')) || blank(config('services.google.client_secret'))) {
            return redirect()->route('login')->withErrors([
                'google' => 'Login dengan Google belum dikonfigurasi. Silakan atur GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET di file .env.',
            ]);
        }

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        if ($request->filled('error')) {
            return redirect()->route('login')->withErrors([
                'google' => 'Login dengan Google dibatalkan. Silakan coba lagi atau masuk menggunakan email dan kata sandi.',
            ]);
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (InvalidStateException) {
            return redirect()->route('login')->withErrors([
                'google' => 'Sesi login Google tidak valid atau telah kedaluwarsa. Silakan coba lagi.',
            ]);
        } catch (Throwable $e) {
            Log::warning('Google OAuth callback gagal', [
                'exception' => $e::class,
                'message' => $e->getMessage(),
            ]);

            return redirect()->route('login')->withErrors([
                'google' => 'Gagal terhubung ke Google. Silakan periksa koneksi Anda dan coba lagi.',
            ]);
        }

        $googleId = $googleUser->getId();
        $email = $googleUser->getEmail();
        $avatar = $googleUser->getAvatar();

        if (blank($googleId) || blank($email)) {
            return redirect()->route('login')->withErrors([
                'google' => 'Data akun Google tidak lengkap (email tidak tersedia). Silakan gunakan akun Google lain.',
            ]);
        }

        $isNewUser = false;

        $user = DB::transaction(function () use ($googleUser, $googleId, $email, $avatar, &$isNewUser) {
            $existingUser = User::where('google_id', $googleId)->first();

            if (! $existingUser) {
                $existingUser = User::where('email', $email)->first();

                if ($existingUser) {
                    $updates = ['google_id' => $googleId];
                    if (blank($existingUser->avatar) && filled($avatar)) {
                        $updates['avatar'] = $avatar;
                    }
                    $existingUser->update($updates);
                }
            } elseif (blank($existingUser->avatar) && filled($avatar)) {
                $existingUser->update(['avatar' => $avatar]);
            }

            if ($existingUser) {
                return $existingUser;
            }

            $isNewUser = true;
            $name = $googleUser->getName() ?: $googleUser->getNickname() ?: Str::before($email, '@');

            $newUser = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Str::random(32),
                'role' => 'tamu',
                'poin' => 500,
                'avatar' => $avatar,
                'google_id' => $googleId,
            ]);

            PointHistory::create([
                'user_id' => $newUser->id,
                'tipe' => 'masuk',
                'poin' => 500,
                'keterangan' => 'Bonus pendaftaran akun baru Archata Reward',
            ]);

            return $newUser;
        });

        Auth::login($user);
        $request->session()->regenerate();

        if (in_array($user->role, ['admin', 'resepsionis'], true)) {
            return redirect()->intended(route('admin.dashboard'));
        }

        $pesanSukses = $isNewUser
            ? 'Pendaftaran dengan Google berhasil! Anda mendapatkan bonus 500 Poin Reward.'
            : 'Berhasil masuk dengan Google! Selamat datang, ' . $user->name . '.';

        return redirect()->intended(route('home'))
            ->with('sukses', $pesanSukses);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}