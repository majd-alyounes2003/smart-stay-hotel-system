<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\MenuItem;
use App\Models\TableReservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestAndStaffTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function user(string $role): User
    {
        return User::where('email', "{$role}@smartstay.test")->firstOrFail();
    }

    public function test_guest_can_book_a_room_and_see_the_bill_in_each_language(): void
    {
        $guest = $this->user('guest');

        $response = $this->actingAs($guest)->post('/bookings', [
            'room_type_id' => 1,
            'check_in' => now()->addDays(10)->toDateString(),
            'check_out' => now()->addDays(12)->toDateString(),
            'guests' => 1,
        ]);

        $booking = Booking::latest('id')->first();
        $response->assertRedirect(route('bookings.show', $booking));

        $this->actingAs($guest)->get(route('bookings.show', $booking) . '?lang=en')->assertOk()->assertSee('Stay of 2 nights');
        $this->actingAs($guest)->get(route('bookings.show', $booking) . '?lang=fa')->assertOk();
    }

    public function test_booking_rejects_bad_dates(): void
    {
        $this->actingAs($this->user('guest'))->post('/bookings', [
            'room_type_id' => 1, 'check_in' => now()->subDay()->toDateString(),
            'check_out' => now()->subDays(2)->toDateString(), 'guests' => 0,
        ])->assertSessionHasErrors(['check_in', 'check_out', 'guests']);
    }

    public function test_guest_cannot_open_someone_elses_booking(): void
    {
        $other = User::create(['name' => 'Other', 'email' => 'other@example.com', 'password' => 'password', 'role' => 'guest']);
        $booking = Booking::firstOrFail();

        $this->actingAs($other)->get(route('bookings.show', $booking))->assertForbidden();
    }

    public function test_in_house_guest_can_order_room_service_charged_to_the_room(): void
    {
        $guest = $this->user('guest');
        $item = MenuItem::where('is_available', true)->whereNull('allergens')->orWhere('allergens', '')->firstOrFail();

        $this->actingAs($guest)->post('/orders', [
            'type' => 'room_service',
            'quantities' => [$item->id => 2],
            'charge_to_room' => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('order_items', ['menu_item_id' => $item->id, 'quantity' => 2]);
    }

    public function test_staff_pages_are_role_protected(): void
    {
        $this->get('/admin')->assertRedirect();
        $this->actingAs($this->user('guest'))->get('/admin')->assertForbidden();
        $this->actingAs($this->user('chef'))->get('/kitchen')->assertOk();
        $this->actingAs($this->user('chef'))->getJson('/kitchen/orders')->assertOk();

        foreach (['/admin', '/admin/bookings', '/admin/rooms', '/admin/menu', '/admin/reservations', '/admin/messages'] as $path) {
            $this->actingAs($this->user('admin'))->get($path . '?lang=en')->assertOk();
        }
    }

    public function test_admin_can_confirm_a_table_reservation(): void
    {
        $reservation = TableReservation::create([
            'code' => 'RT-TEST01', 'name' => 'Omar', 'email' => 'omar@example.com', 'phone' => '0944000000',
            'date' => now()->addDay()->toDateString(), 'time' => '20:00', 'party_size' => 2,
            'status' => 'pending', 'locale' => 'en',
        ]);

        $this->actingAs($this->user('admin'))
            ->post(route('admin.reservations.status', $reservation), ['status' => 'confirmed'])
            ->assertRedirect();

        $this->assertSame('confirmed', $reservation->fresh()->status);
    }

    public function test_api_follows_accept_language(): void
    {
        $this->getJson('/api/room-types', ['Accept-Language' => 'en'])
            ->assertOk()->assertJsonFragment(['localized_name' => 'Single Room']);
        $this->getJson('/api/menu', ['Accept-Language' => 'fa'])->assertOk();

        $token = $this->postJson('/api/login', ['email' => 'guest@smartstay.test', 'password' => 'password'])
            ->assertOk()->json('token');
        $this->assertNotEmpty($token);

        $booking = Booking::firstOrFail();
        $this->withToken($token)->getJson('/api/bookings/' . $booking->id, ['Accept-Language' => 'en'])
            ->assertOk()->assertJsonFragment(['label' => 'Stay of 3 nights — room 103 (Double Room)']);
    }
}
