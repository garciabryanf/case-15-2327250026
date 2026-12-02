<?php

namespace Tests\Feature;

use App\Models\CafeTable;
use App\Models\Reservation;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(CarbonImmutable::parse('2026-11-30 03:00:00', 'UTC'));
    }

    public function test_only_approved_customers_can_open_or_submit_reservations(): void
    {
        $table = $this->createTable();
        $payload = $this->reservationInput($table);

        $this->get(route('reservations.index'))->assertRedirect(route('login'));
        $this->post(route('reservations.store'), $payload)->assertRedirect(route('login'));

        $pending = $this->createCustomer('pending@example.test', 'pending');
        $rejected = $this->createCustomer('rejected@example.test', 'rejected');

        foreach ([$pending, $rejected] as $customer) {
            $this->actingAs($customer)->get(route('reservations.index'))->assertForbidden();
            $this->post(route('reservations.store'), $payload)->assertForbidden();
        }

        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_a_customer_creates_a_pending_reservation_and_sees_only_their_own_records(): void
    {
        $table = $this->createTable();
        $customer = $this->createCustomer('customer@example.test');
        $otherCustomer = $this->createCustomer('other@example.test');
        $otherReservation = $this->createReservation(
            $otherCustomer,
            $table,
            '2026-12-01 06:00:00',
            '2026-12-01 07:00:00',
        );

        $this->actingAs($customer)->post(route('reservations.store'), $this->reservationInput($table))
            ->assertRedirect(route('reservations.index'));

        $this->assertDatabaseHas('reservations', [
            'user_id' => $customer->id,
            'cafe_table_id' => $table->id,
            'starts_at' => '2026-12-01 04:00:00',
            'ends_at' => '2026-12-01 05:00:00',
            'party_size' => 3,
            'status' => 'pending',
        ]);

        $this->get(route('reservations.index'))
            ->assertOk()
            ->assertSee('Menunggu')
            ->assertViewHas('reservations', fn ($reservations): bool => $reservations->count() === 1
                    && $reservations->first()->user_id === $customer->id
                    && $reservations->first()->id !== $otherReservation->id
            );
    }

    public function test_a_reservation_rejects_a_past_time_and_a_party_over_capacity(): void
    {
        $table = $this->createTable();
        $customer = $this->createCustomer('customer@example.test');

        $this->actingAs($customer)->from(route('reservations.index'))
            ->post(route('reservations.store'), $this->reservationInput($table, [
                'date' => '2026-11-30',
                'start_time' => '09:30',
            ]))
            ->assertRedirect(route('reservations.index'))
            ->assertSessionHasErrors('start_time');

        $this->from(route('reservations.index'))
            ->post(route('reservations.store'), $this->reservationInput($table, ['party_size' => 5]))
            ->assertRedirect(route('reservations.index'))
            ->assertSessionHasErrors([
                'party_size' => "Jumlah tamu melebihi kapasitas meja. Meja {$table->code} maksimal 4 orang.",
            ]);

        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_active_bookings_block_overlaps_only_on_the_same_table(): void
    {
        $table = $this->createTable();
        $otherTable = $this->createTable('M02');
        $customer = $this->createCustomer('customer@example.test');
        $otherCustomer = $this->createCustomer('other@example.test');

        $this->createReservation($otherCustomer, $table, '2026-12-01 03:30:00', '2026-12-01 04:30:00');
        $this->createReservation($otherCustomer, $table, '2026-12-01 07:00:00', '2026-12-01 08:00:00', 'approved');

        $this->actingAs($customer)->from(route('reservations.index'))
            ->post(route('reservations.store'), $this->reservationInput($table))
            ->assertSessionHasErrors('start_time');

        $this->from(route('reservations.index'))
            ->post(route('reservations.store'), $this->reservationInput($table, ['start_time' => '14:30']))
            ->assertSessionHasErrors('start_time');

        $this->post(route('reservations.store'), $this->reservationInput($table, ['start_time' => '11:30']))
            ->assertRedirect(route('reservations.index'));

        $this->post(route('reservations.store'), $this->reservationInput($otherTable))
            ->assertRedirect(route('reservations.index'));

        $this->assertDatabaseHas('reservations', [
            'user_id' => $customer->id,
            'cafe_table_id' => $table->id,
            'starts_at' => '2026-12-01 04:30:00',
        ]);
        $this->assertDatabaseHas('reservations', [
            'user_id' => $customer->id,
            'cafe_table_id' => $otherTable->id,
            'starts_at' => '2026-12-01 04:00:00',
        ]);
        $this->assertDatabaseCount('reservations', 4);
    }

    public function test_only_an_admin_can_decide_once_and_a_rejected_slot_can_be_reused(): void
    {
        $table = $this->createTable();
        $customer = $this->createCustomer('customer@example.test');
        $otherCustomer = $this->createCustomer('other@example.test');
        $admin = User::factory()->create([
            'email' => 'admin@example.test',
            'role' => 'admin',
            'approval_status' => 'approved',
        ]);
        $accepted = $this->createReservation($customer, $table, '2026-12-01 02:00:00', '2026-12-01 03:00:00');
        $rejected = $this->createReservation($customer, $table, '2026-12-01 04:00:00', '2026-12-01 05:00:00');

        $this->actingAs($customer)->get(route('admin.reservations.index'))->assertForbidden();
        $this->patch(route('admin.reservations.update', $accepted), ['decision' => 'approved'])->assertForbidden();

        $this->actingAs($admin)->get(route('admin.reservations.index'))
            ->assertOk()
            ->assertSee($customer->email);

        $this->patch(route('admin.reservations.update', $accepted), ['decision' => 'approved'])
            ->assertRedirect(route('admin.reservations.index'));
        $this->patch(route('admin.reservations.update', $rejected), ['decision' => 'rejected'])
            ->assertRedirect(route('admin.reservations.index'));

        $this->patch(route('admin.reservations.update', $accepted), ['decision' => 'rejected'])
            ->assertSessionHasErrors('decision');

        $this->assertSame('approved', $accepted->fresh()->status);
        $this->assertSame('rejected', $rejected->fresh()->status);

        $this->actingAs($otherCustomer)->post(route('reservations.store'), $this->reservationInput($table))
            ->assertRedirect(route('reservations.index'));

        $this->assertDatabaseHas('reservations', [
            'user_id' => $otherCustomer->id,
            'cafe_table_id' => $table->id,
            'starts_at' => '2026-12-01 04:00:00',
            'status' => 'pending',
        ]);
    }

    public function test_an_admin_cannot_approve_a_request_conflicting_with_an_approved_reservation(): void
    {
        $table = $this->createTable();
        $customer = $this->createCustomer('customer@example.test');
        $otherCustomer = $this->createCustomer('other@example.test');
        $admin = User::factory()->create(['role' => 'admin', 'approval_status' => 'approved']);
        $this->createReservation($otherCustomer, $table, '2026-12-01 03:30:00', '2026-12-01 04:30:00', 'approved');
        $pending = $this->createReservation($customer, $table, '2026-12-01 04:00:00', '2026-12-01 05:00:00');

        $this->actingAs($admin)->from(route('admin.reservations.index'))
            ->patch(route('admin.reservations.update', $pending), ['decision' => 'approved'])
            ->assertRedirect(route('admin.reservations.index'))
            ->assertSessionHasErrors('decision');

        $this->assertSame('pending', $pending->fresh()->status);
    }

    public function test_a_customer_note_is_optional_and_shown_to_the_admin(): void
    {
        $table = $this->createTable();
        $customer = $this->createCustomer('customer@example.test');
        $admin = User::factory()->create(['role' => 'admin', 'approval_status' => 'approved']);

        $this->actingAs($customer)
            ->post(route('reservations.store'), $this->reservationInput($table, ['catatan' => 'Dekat jendela <b>']))
            ->assertSessionHasNoErrors();
        $this->post(route('reservations.store'), $this->reservationInput($table, ['start_time' => '13:00', 'catatan' => '']))
            ->assertSessionHasNoErrors();
        $this->post(route('reservations.store'), $this->reservationInput($table, ['start_time' => '15:00', 'catatan' => str_repeat('a', 501)]))
            ->assertSessionHasErrors('catatan');

        $this->assertDatabaseCount('reservations', 2);
        $this->assertDatabaseHas('reservations', ['catatan' => 'Dekat jendela <b>']);
        $this->assertDatabaseHas('reservations', ['catatan' => null]);

        $this->actingAs($admin)->get(route('admin.reservations.index'))
            ->assertOk()
            ->assertSee('Dekat jendela <b>');
    }

    private function createTable(string $code = 'M01'): CafeTable
    {
        return CafeTable::create(['code' => $code, 'capacity' => 4, 'is_active' => true]);
    }

    private function createCustomer(string $email, string $status = 'approved'): User
    {
        return User::factory()->create([
            'email' => $email,
            'role' => 'customer',
            'approval_status' => $status,
        ]);
    }

    private function createReservation(
        User $customer,
        CafeTable $table,
        string $start,
        string $end,
        string $status = 'pending',
    ): Reservation {
        return Reservation::query()->forceCreate([
            'user_id' => $customer->id,
            'cafe_table_id' => $table->id,
            'starts_at' => $start,
            'ends_at' => $end,
            'party_size' => 2,
            'status' => $status,
        ]);
    }

    private function reservationInput(CafeTable $table, array $changes = []): array
    {
        return array_replace([
            'cafe_table_id' => $table->id,
            'date' => '2026-12-01',
            'start_time' => '11:00',
            'party_size' => 3,
        ], $changes);
    }
}
