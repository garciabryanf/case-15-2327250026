<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function register(Request $request): RedirectResponse
    {
        $this->normalizeEmail($request);

        $attributes = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ], [
            'email.unique' => 'Alamat email ini sudah digunakan.',
            'password.confirmed' => 'Konfirmasi kata sandi harus sama.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        try {
            $customer = User::create($attributes);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['email' => 'Alamat email ini sudah digunakan.']);
        }

        Auth::login($customer);
        $request->session()->regenerate();

        return to_route('account.status')->with('status', 'Pendaftaran berhasil. Admin akan memeriksa akunmu.');
    }

    public function login(Request $request): RedirectResponse
    {
        $this->normalizeEmail($request);

        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:72'],
        ]);

        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi kurang tepat.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        if ($request->user()->can('review-accounts')) {
            return to_route('admin.accounts.index');
        }

        return to_route('account.status');
    }

    public function status(Request $request): View
    {
        return view('accounts.status', ['account' => $request->user()]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home');
    }

    private function normalizeEmail(Request $request): void
    {
        $email = $request->input('email');

        if (is_string($email)) {
            $request->merge(['email' => Str::lower($email)]);
        }
    }
}
