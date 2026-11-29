<?php

namespace Tests\Feature;

use App\Models\CafeTable;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    public function test_a_customer_can_submit_payment_proof_for_an_approved_reservation(): void
    {
        $customer = $this->user();
        $reservation = $this->reservation($customer);
        $page = route('reservations.payments.show', $reservation);

        $this->actingAs($customer)->get($page)->assertOk();
        $this->post(route('reservations.payments.store', $reservation), $this->paymentInput())
            ->assertRedirect($page);

        $payment = Payment::query()->sole();
        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'reservation_id' => $reservation->id,
            'payer_name' => 'Nama Pengirim',
            'amount' => 150000,
            'status' => 'pending',
        ]);
        Storage::disk('local')->assertExists($payment->proof_path);

        $this->get($page)->assertOk()->assertSee('Nama Pengirim')->assertSee('Menunggu');
        $this->get(route('payments.proof', $payment))->assertDownload();
    }

    public function test_only_an_approved_customer_can_confirm_payment_for_their_own_approved_reservation(): void
    {
        $customer = $this->user();
        $otherCustomer = $this->user();
        $pendingCustomer = $this->user(approvalStatus: 'pending');
        $approvedReservation = $this->reservation($customer);
        $unapprovedReservation = $this->reservation($customer, 'pending');
        $pendingCustomersReservation = $this->reservation($pendingCustomer);

        $this->get(route('reservations.payments.show', $approvedReservation))
            ->assertRedirect(route('login'));
        $this->post(route('reservations.payments.store', $approvedReservation), $this->paymentInput())
            ->assertRedirect(route('login'));

        $this->actingAs($otherCustomer)->get(route('reservations.payments.show', $approvedReservation))
            ->assertNotFound();
        $this->post(route('reservations.payments.store', $approvedReservation), $this->paymentInput())
            ->assertNotFound();

        $this->actingAs($customer)->get(route('reservations.payments.show', $unapprovedReservation))
            ->assertForbidden();
        $this->post(route('reservations.payments.store', $unapprovedReservation), $this->paymentInput())
            ->assertForbidden();

        $this->actingAs($pendingCustomer)
            ->post(route('reservations.payments.store', $pendingCustomersReservation), $this->paymentInput())
            ->assertForbidden();

        $this->assertDatabaseCount('payments', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_payment_rejects_invalid_amount_and_unsupported_or_oversized_proofs(): void
    {
        $customer = $this->user();
        $reservation = $this->reservation($customer);
        $page = route('reservations.payments.show', $reservation);
        $store = route('reservations.payments.store', $reservation);

        $this->actingAs($customer)->from($page)->post($store, $this->paymentInput([
            'amount' => 0,
            'proof' => UploadedFile::fake()->create('catatan.txt', 20, 'text/plain'),
        ]))->assertRedirect($page)->assertSessionHasErrors(['amount', 'proof']);

        $this->from($page)->post($store, $this->paymentInput([
            'proof' => UploadedFile::fake()->create('bukti.pdf', 2049, 'application/pdf'),
        ]))->assertRedirect($page)->assertSessionHasErrors('proof');

        $this->assertDatabaseCount('payments', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_a_pending_or_accepted_confirmation_blocks_another_upload(): void
    {
        $customer = $this->user();
        $reservation = $this->reservation($customer);
        $page = route('reservations.payments.show', $reservation);
        $store = route('reservations.payments.store', $reservation);

        $this->actingAs($customer)->post($store, $this->paymentInput())->assertRedirect($page);
        $payment = Payment::query()->sole();

        $this->from($page)->post($store, $this->paymentInput())
            ->assertRedirect($page)->assertSessionHasErrors('proof');

        $this->actingAs($this->user('admin'))->patch(route('admin.payments.update', $payment), [
            'decision' => 'approved',
        ])->assertRedirect(route('admin.payments.index'));

        $this->actingAs($customer)->from($page)->post($store, $this->paymentInput())
            ->assertRedirect($page)->assertSessionHasErrors('proof');

        $this->assertDatabaseCount('payments', 1);
        $this->assertSame([$payment->proof_path], Storage::disk('local')->allFiles());
        $this->assertSame('approved', $payment->fresh()->status);
    }

    public function test_a_customer_can_resubmit_after_rejection_without_losing_the_previous_attempt(): void
    {
        $customer = $this->user();
        $reservation = $this->reservation($customer);
        $page = route('reservations.payments.show', $reservation);
        $store = route('reservations.payments.store', $reservation);

        $this->actingAs($customer)->post($store, $this->paymentInput())->assertRedirect($page);
        $rejectedPayment = Payment::query()->sole();

        $this->actingAs($this->user('admin'))->patch(route('admin.payments.update', $rejectedPayment), [
            'decision' => 'rejected',
        ])->assertRedirect(route('admin.payments.index'));

        $this->actingAs($customer)->get($page)->assertOk()->assertSee('Ditolak');
        $this->post($store, $this->paymentInput(['payer_name' => 'Pengirim Kedua']))
            ->assertRedirect($page);

        $retry = Payment::query()->whereKeyNot($rejectedPayment->id)->sole();
        $this->assertDatabaseCount('payments', 2);
        $this->assertSame('rejected', $rejectedPayment->fresh()->status);
        $this->assertSame('pending', $retry->status);
        $this->assertSame($reservation->id, $retry->reservation_id);
        Storage::disk('local')->assertExists([$rejectedPayment->proof_path, $retry->proof_path]);

        $this->get($page)->assertOk()->assertSee('Pengirim Kedua')->assertSee('Menunggu');
    }

    public function test_payment_proof_is_private_to_its_customer_and_an_approved_admin(): void
    {
        $customer = $this->user();
        $reservation = $this->reservation($customer);
        $this->actingAs($customer)->post(route('reservations.payments.store', $reservation), $this->paymentInput())
            ->assertRedirect(route('reservations.payments.show', $reservation));

        $payment = Payment::query()->sole();
        $proof = route('payments.proof', $payment);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->get($proof)->assertRedirect(route('login'));
        $this->actingAs($this->user())->get($proof)->assertNotFound();
        $this->actingAs($this->user('admin', 'pending'))->get($proof)->assertNotFound();
        $this->actingAs($this->user('admin'))->get($proof)->assertDownload();
    }

    public function test_an_admin_can_decide_a_payment_only_once(): void
    {
        $customer = $this->user();
        $reservation = $this->reservation($customer);
        $this->actingAs($customer)->post(route('reservations.payments.store', $reservation), $this->paymentInput())
            ->assertRedirect(route('reservations.payments.show', $reservation));

        $payment = Payment::query()->sole();
        $index = route('admin.payments.index');
        $update = route('admin.payments.update', $payment);

        $this->get($index)->assertForbidden();
        $this->patch($update, ['decision' => 'approved'])->assertForbidden();
        $this->actingAs($this->user('admin', 'pending'))->patch($update, ['decision' => 'approved'])
            ->assertForbidden();

        $this->actingAs($this->user('admin'))->get($index)->assertOk()->assertSee('Nama Pengirim');
        $this->from($index)->patch($update, ['decision' => 'unknown'])
            ->assertRedirect($index)->assertSessionHasErrors('decision');
        $this->assertSame('pending', $payment->fresh()->status);

        $this->patch($update, ['decision' => 'approved'])->assertRedirect($index);
        $this->from($index)->patch($update, ['decision' => 'rejected'])
            ->assertRedirect($index)->assertSessionHasErrors('decision');
        $this->assertSame('approved', $payment->fresh()->status);
    }

    private function user(string $role = 'customer', string $approvalStatus = 'approved'): User
    {
        return User::factory()->create([
            'role' => $role,
            'approval_status' => $approvalStatus,
        ]);
    }

    private function reservation(User $customer, string $status = 'approved'): Reservation
    {
        $table = CafeTable::query()->firstOrCreate(
            ['code' => 'P01'],
            ['capacity' => 4, 'is_active' => true],
        );
        $start = now()->addDay()->startOfHour();

        return Reservation::query()->forceCreate([
            'user_id' => $customer->id,
            'cafe_table_id' => $table->id,
            'starts_at' => $start,
            'ends_at' => $start->copy()->addHour(),
            'party_size' => 2,
            'status' => $status,
        ]);
    }

    private function paymentInput(array $changes = []): array
    {
        return array_replace([
            'payer_name' => 'Nama Pengirim',
            'amount' => 150000,
            'proof' => UploadedFile::fake()->createWithContent('bukti.pdf', "%PDF-1.4\n%%EOF\n"),
        ], $changes);
    }
}
