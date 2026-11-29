<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PaymentReviewController extends Controller
{
    public function index(): View
    {
        return view('admin.payments.index', [
            'payments' => Payment::with(['reservation.cafeTable', 'reservation.user'])
                ->orderByRaw('CASE WHEN status = ? THEN 0 ELSE 1 END', [Payment::PENDING])
                ->latest('id')
                ->paginate(12),
        ]);
    }

    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $decision = $request->validate([
            'decision' => ['required', Rule::in([Payment::APPROVED, Payment::REJECTED])],
        ])['decision'];

        DB::transaction(function () use ($payment, $decision): void {
            Reservation::query()->lockForUpdate()->findOrFail($payment->reservation_id);
            $current = Payment::query()->lockForUpdate()->findOrFail($payment->id);

            if ($current->status !== Payment::PENDING) {
                throw ValidationException::withMessages(['decision' => 'Pembayaran ini sudah diperiksa.']);
            }

            if ($decision === Payment::APPROVED && ! Storage::disk('local')->exists($current->proof_path)) {
                throw ValidationException::withMessages(['decision' => 'Bukti pembayaran tidak ditemukan.']);
            }

            $current->update(['status' => $decision]);
        });

        return to_route('admin.payments.index')->with('status', 'Keputusan pembayaran berhasil disimpan.');
    }
}
