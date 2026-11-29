<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AccountReviewController extends Controller
{
    public function index(): View
    {
        $accounts = User::query()
            ->where('role', 'customer')
            ->where('approval_status', 'pending')
            ->orderBy('id')
            ->paginate(12);

        return view('admin.accounts.index', ['accounts' => $accounts]);
    }

    public function update(Request $request, User $account): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', Rule::in(['approved', 'rejected'])],
        ]);

        abort_unless($account->role === 'customer', 404);

        $updated = User::query()
            ->whereKey($account->id)
            ->where('role', 'customer')
            ->where('approval_status', 'pending')
            ->update(['approval_status' => $validated['decision']]);

        if ($updated === 0) {
            return to_route('admin.accounts.index')->withErrors([
                'decision' => 'Akun ini sudah diperiksa.',
            ]);
        }

        return to_route('admin.accounts.index')->with('status', 'Keputusan verifikasi berhasil disimpan.');
    }
}
