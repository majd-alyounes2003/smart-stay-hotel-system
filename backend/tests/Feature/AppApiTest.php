<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\TableReservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Endpoints the guest app uses for the same features as the website. */
class AppApiTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_info_gives_hotel_details_in_the_requested_language(): void
    {
        $this->getJson('/api/info', ['Accept-Language' => 'en'])
            ->assertOk()
            ->assertJsonPath('address', config('hotel.address.en'))
            ->assertJsonPath('check_in', config('hotel.check_in_time'))
            ->assertJsonStructure(['contact', 'restaurant' => ['slots'], 'services', 'gallery', 'images' => ['hero'], 'stats', 'dictionary_version']);
    }

    public function test_room_details_include_amenities_and_tonight(): void
    {
        $this->getJson('/api/room-types/1')->assertOk()->assertJsonStructure(['amenities', 'free_tonight', 'rooms_count', 'translations']);
        $this->getJson('/api/room-types')->assertOk()->assertJsonStructure([['free_tonight']]);
        $this->getJson('/api/room-types/999')->assertNotFound();
    }

    public function test_table_reservation_from_the_app(): void
    {
        $payload = [
            'name' => 'Omar', 'email' => 'omar@example.com', 'phone' => '+963 944 000 000',
            'date' => now()->addDays(2)->toDateString(), 'time' => '20:00', 'party_size' => 3,
        ];

        // A visitor can reserve without an account.
        $this->postJson('/api/reservations', $payload)->assertCreated()->assertJsonPath('status', 'pending');

        // A signed-in guest sees their reservations.
        $guest = User::where('email', 'guest@smartstay.test')->firstOrFail();
        $token = $guest->createToken('test')->plainTextToken;
        $this->withToken($token)->postJson('/api/reservations', $payload)->assertCreated();
        $this->withToken($token)->getJson('/api/reservations')->assertOk()->assertJsonCount(1);

        $this->assertSame(2, TableReservation::count());
        $this->postJson('/api/reservations', ['party_size' => 99], ['Accept-Language' => 'fa'])
            ->assertStatus(422)->assertJsonValidationErrors(['name', 'email', 'phone', 'date', 'time', 'party_size']);
    }

    public function test_contact_message_from_the_app(): void
    {
        $this->postJson('/api/contact', [
            'name' => 'Lina', 'email' => 'lina@example.com', 'subject' => 'Private dinner',
            'message' => 'Do you host private dinners for 30 people?',
        ], ['Accept-Language' => 'en'])->assertCreated()->assertJsonPath('message', __('msg.contact_sent', [], 'en'));

        $this->assertSame(1, ContactMessage::count());
        $this->postJson('/api/contact', [])->assertStatus(422);
    }
}
