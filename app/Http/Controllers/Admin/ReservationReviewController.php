<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CafeTable;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ReservationReviewController extends Controller
{
    public function index(): View
    {
        return view('admin.reservations.index', [
            'reservations' => Reservation::with(['cafeTable', 'user'])->latest('id')->paginate(12),
        ]);
    }

    public function update(Request $request, Reservation $reservation): RedirectResponse
    {
        $decision = $request->validate([
            'decision' => ['required', Rule::in([Reservation::APPROVED, Reservation::REJECTED])],
        ])['decision'];

        DB::transaction(function () use ($reservation, $decision): void {
            $table = CafeTable::query()->lockForUpdate()->findOrFail($reservation->cafe_table_id);
            $requestToReview = Reservation::query()->lockForUpdate()->findOrFail($reservation->id);

            if ($requestToReview->status !== Reservation::PENDING) {
                throw ValidationException::withMessages(['decision' => 'Reservasi ini sudah diperiksa.']);
            }

            if ($decision === Reservation::APPROVED) {
                $this->validateApproval($table, $requestToReview);
            }

            $requestToReview->update(['status' => $decision]);
        });

        return to_route('admin.reservations.index')->with('status', 'Keputusan reservasi berhasil disimpan.');
    }

    private function validateApproval(CafeTable $table, Reservation $reservation): void
    {
        if (! $reservation->starts_at->isFuture()) {
            throw ValidationException::withMessages(['decision' => 'Jadwal reservasi sudah lewat.']);
        }

        if (! $table->is_active || $reservation->party_size > $table->capacity) {
            throw ValidationException::withMessages(['decision' => 'Meja tidak tersedia untuk jumlah tamu pada pengajuan ini.']);
        }

        $occupied = $table->reservations()
            ->where('status', Reservation::APPROVED)
            ->whereKeyNot($reservation->id)
            ->overlapping($reservation->starts_at, $reservation->ends_at)
            ->exists();

        if ($occupied) {
            throw ValidationException::withMessages(['decision' => 'Meja sudah terisi oleh reservasi lain pada jam tersebut.']);
        }
    }
}
