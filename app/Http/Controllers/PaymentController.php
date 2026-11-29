<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PaymentController extends Controller
{
    public function show(Request $request, Reservation $reservation): View
    {
        $this->authorizeReservation($request, $reservation);

        $reservation->load(['cafeTable', 'latestPayment']);

        return view('payments.show', [
            'reservation' => $reservation,
            'payment' => $reservation->latestPayment,
        ]);
    }

    public function store(Request $request, Reservation $reservation): RedirectResponse
    {
        $this->authorizeReservation($request, $reservation);

        $validated = $request->validate([
            'payer_name' => ['required', 'string', 'max:100'],
            'amount' => ['required', 'integer', 'min:1', 'max:'.Payment::MAX_AMOUNT],
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:'.Payment::MAX_PROOF_KILOBYTES],
        ], [
            'proof.mimes' => 'Pilih bukti dalam format JPG, PNG, atau PDF.',
            'proof.max' => 'Ukuran bukti pembayaran maksimal 2 MB.',
        ]);

        $disk = Storage::disk('local');
        $proofPath = null;

        try {
            DB::transaction(function () use ($request, $reservation, $validated, $disk, &$proofPath): void {
                $current = Reservation::query()->lockForUpdate()->findOrFail($reservation->id);
                $this->authorizeReservation($request, $current);

                $latestPayment = $current->latestPayment()->first();
                if ($latestPayment && $latestPayment->status !== Payment::REJECTED) {
                    throw ValidationException::withMessages([
                        'proof' => 'Sudah ada konfirmasi yang menunggu verifikasi atau sudah diterima.',
                    ]);
                }

                $proofPath = $disk->putFile('payment-proofs', $validated['proof'], 'private');
                if ($proofPath === false) {
                    Log::warning('Penyimpanan bukti pembayaran gagal.', ['reservation_id' => $current->id]);

                    throw ValidationException::withMessages(['proof' => 'Bukti gagal disimpan. Silakan coba lagi.']);
                }

                $current->payments()->create([
                    'payer_name' => $validated['payer_name'],
                    'amount' => $validated['amount'],
                    'proof_path' => $proofPath,
                    'status' => Payment::PENDING,
                ]);
            });
        } catch (Throwable $error) {
            if (is_string($proofPath) && ! $disk->delete($proofPath)) {
                Log::warning('Bukti dari konfirmasi yang gagal tidak dapat dihapus.', ['reservation_id' => $reservation->id]);
            }

            throw $error;
        }

        return to_route('reservations.payments.show', $reservation)
            ->with('status', 'Bukti pembayaran dikirim untuk diperiksa admin.');
    }

    public function download(Request $request, Payment $payment): StreamedResponse
    {
        $user = $request->user();
        abort_unless(
            $user->can('access-admin')
                || ($user->can('make-reservations') && $payment->reservation->user_id === $user->id),
            404,
        );

        $disk = Storage::disk('local');
        abort_unless($disk->exists($payment->proof_path), 404, 'Bukti pembayaran tidak ditemukan.');

        $extension = pathinfo($payment->proof_path, PATHINFO_EXTENSION);

        return $disk->download($payment->proof_path, 'bukti-pembayaran-'.$payment->id.'.'.$extension, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function authorizeReservation(Request $request, Reservation $reservation): void
    {
        abort_unless($reservation->user_id === $request->user()->id, 404);
        abort_unless($reservation->status === Reservation::APPROVED, 403);
    }
}
