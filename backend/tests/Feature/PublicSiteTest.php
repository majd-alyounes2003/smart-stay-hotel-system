<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\TableReservation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public static function pages(): array
    {
        return [['/'], ['/about'], ['/rooms'], ['/rooms/1'], ['/restaurant'], ['/gallery'], ['/services'], ['/contact'], ['/booking'], ['/menu'], ['/login'], ['/register']];
    }

    /** @dataProvider pages */
    public function test_every_public_page_renders_in_every_language(string $path): void
    {
        foreach (['ar' => 'rtl', 'en' => 'ltr', 'fa' => 'rtl'] as $locale => $dir) {
            $this->get($path . '?lang=' . $locale)
                ->assertOk()
                ->assertSee('<html lang="' . $locale . '" dir="' . $dir . '"', false);
        }
    }

    public function test_language_is_remembered_in_a_cookie(): void
    {
        $this->get('/lang/fa')->assertRedirect()->assertCookie('locale', 'fa', false);
        $this->withUnencryptedCookie('locale', 'en')->get('/rooms')->assertSee('<html lang="en"', false);
    }

    public function test_dictionaries_have_identical_keys(): void
    {
        $keys = [];
        foreach (['ar', 'en', 'fa'] as $locale) {
            $this->get("/i18n/{$locale}.json")->assertOk()->assertHeader('Content-Type', 'application/json; charset=utf-8');
            $dict = json_decode(file_get_contents(lang_path("{$locale}.json")), true);
            $this->assertNotEmpty($dict);
            $keys[$locale] = array_keys($dict);
            sort($keys[$locale]);
        }
        $this->assertSame($keys['en'], $keys['ar']);
        $this->assertSame($keys['en'], $keys['fa']);
        $this->get('/i18n/xx.json')->assertNotFound();
    }

    public function test_room_content_is_translated(): void
    {
        $this->get('/rooms?lang=en')->assertSee('Single Room');
        $this->get('/rooms?lang=ar')->assertSee('غرفة مفردة');
    }

    public function test_contact_form_stores_a_message(): void
    {
        $this->post('/contact', [
            'name' => 'Lina', 'email' => 'lina@example.com', 'subject' => 'Wedding dinner',
            'message' => 'Do you host private dinners for 30 people?',
        ])->assertRedirect('/contact')->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', ['email' => 'lina@example.com']);
    }

    public function test_contact_form_validates_and_ignores_bots(): void
    {
        $this->post('/contact', ['name' => '', 'email' => 'nope'])->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->post('/contact', [
            'name' => 'Bot', 'email' => 'bot@example.com', 'subject' => 'Spam spam',
            'message' => 'Buy cheap things now please', 'website' => 'http://spam.test',
        ]);
        $this->assertSame(0, ContactMessage::count());
    }

    public function test_table_reservation_flow(): void
    {
        $date = now()->addDays(3)->toDateString();

        $this->post('/restaurant/reservations', [
            'name' => 'Omar', 'email' => 'omar@example.com', 'phone' => '+963 944 000 000',
            'date' => $date, 'time' => '19:30', 'party_size' => 4,
        ])->assertRedirect('/restaurant/reservations/confirmed');

        $reservation = TableReservation::first();
        $this->assertSame('pending', $reservation->status);
        $this->assertSame(4, (int) $reservation->party_size);

        $this->withSession(['reservation_id' => $reservation->id])
            ->get('/restaurant/reservations/confirmed')->assertOk()->assertSee($reservation->code);
    }

    public function test_table_reservation_rejects_invalid_times_and_large_parties(): void
    {
        $this->post('/restaurant/reservations', [
            'name' => 'Omar', 'email' => 'omar@example.com', 'phone' => '0944000000',
            'date' => now()->subDay()->toDateString(), 'time' => '03:00', 'party_size' => 50,
        ])->assertSessionHasErrors(['date', 'time', 'party_size']);
    }

    public function test_confirmation_page_needs_a_fresh_reservation(): void
    {
        $this->get('/restaurant/reservations/confirmed')->assertRedirect();
    }

    public function test_login_redirect_only_accepts_local_paths(): void
    {
        $this->get('/login?redirect=https://evil.test/x');
        $this->post('/login', ['email' => 'guest@smartstay.test', 'password' => 'password'])
            ->assertRedirect();
        $this->assertStringNotContainsString('evil.test', (string) session('url.intended'));
    }
}
