<?php

namespace App\Http\Controllers;

use App\Models\CafeTable;
use App\Models\Reservation;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        return view('reservations.index', [
            'tables' => CafeTable::query()->where('is_active', true)->orderBy('code')->get(),
            'reservations' => $request->user()->reservations()->with(['cafeTable', 'latestPayment'])->latest('id')->paginate(10),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'cafe_table_id' => ['required', 'integer', 'min:1'],
            'date' => ['required', 'date_format:Y-m-d'],
            'start_time' => ['required', 'date_format:H:i'],
            'party_size' => ['required', 'integer', 'min:1'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'catatan.max' => 'Catatan maksimal 500 karakter.',
        ]);

        $startsAt = CarbonImmutable::createFromFormat(
            '!Y-m-d H:i',
            $validated['date'].' '.$validated['start_time'],
            Reservation::TIMEZONE,
        )->utc();
        $endsAt = $startsAt->addMinutes(Reservation::DURATION_MINUTES);

        DB::transaction(function () use ($request, $validated, $startsAt, $endsAt): void {
            $table = CafeTable::query()->lockForUpdate()->find($validated['cafe_table_id']);

            if (! $table?->is_active) {
                throw ValidationException::withMessages(['cafe_table_id' => 'Pilih meja yang tersedia.']);
            }

            if ($validated['party_size'] > $table->capacity) {
                throw ValidationException::withMessages([
                    'party_size' => "Jumlah tamu melebihi kapasitas meja. Meja {$table->code} maksimal {$table->capacity} orang.",
                ]);
            }

            if (! $startsAt->isFuture()) {
                throw ValidationException::withMessages(['start_time' => 'Pilih tanggal dan jam yang belum lewat.']);
            }

            if ($endsAt->year > 9999) {
                throw ValidationException::withMessages(['date' => 'Pilih tanggal yang dapat disimpan.']);
            }

            $occupied = $table->reservations()
                ->whereIn('status', [Reservation::PENDING, Reservation::APPROVED])
                ->overlapping($startsAt, $endsAt)
                ->exists();

            if ($occupied) {
                throw ValidationException::withMessages(['start_time' => 'Meja sudah diajukan atau dipesan pada jam tersebut.']);
            }

            $request->user()->reservations()->create([
                'cafe_table_id' => $table->id,
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'party_size' => $validated['party_size'],
                'catatan' => $validated['catatan'] ?? null,
                'status' => Reservation::PENDING,
            ]);
        });

        return to_route('reservations.index')->with('status', 'Pengajuan reservasi dikirim. Kamu bisa memantau statusnya di halaman ini.');
    }
}
