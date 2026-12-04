<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\Test;

class InquiryRecaptchaTest extends SeededTestCase
{
    private const VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'decorron.recaptcha.v3_site_key' => 'v3-site',
            'decorron.recaptcha.v3_secret_key' => 'v3-secret',
            'decorron.recaptcha.v2_site_key' => 'v2-site',
            'decorron.recaptcha.v2_secret_key' => 'v2-secret',
            'decorron.recaptcha.min_score' => 0.5,
        ]);
        Mail::fake();
    }

    /** @return array<string, mixed> */
    private function validData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Мария Иванова',
            'phone' => '+359 888 123 456',
            'email' => 'maria@example.com',
            'message' => 'Здравейте, търсим декорация за кръщене за около 40 гости.',
            'consent' => '1',
            'website' => '',
            'ts' => encrypt(time() - 30),
            'recaptcha_token' => 'v3-token',
        ], $overrides);
    }

    #[Test]
    public function the_form_runs_the_invisible_check_and_the_policy_allows_google(): void
    {
        $response = $this->get('/kontakti');

        $response->assertSee('data-recaptcha-v3="v3-site"', false);
        $response->assertSee('https://www.google.com/recaptcha/api.js?render=v3-site', false);
        $response->assertDontSee('data-recaptcha-challenge', false);
        $this->assertStringContainsString('https://www.gstatic.com/recaptcha/', $response->headers->get('Content-Security-Policy'));
    }

    #[Test]
    public function a_human_score_sends_the_inquiry_without_a_challenge(): void
    {
        Http::fake([self::VERIFY_URL => Http::response(['success' => true, 'action' => 'inquiry', 'score' => 0.9])]);

        $this->from('/kontakti')->post('/kontakti', $this->validData())
            ->assertRedirect('/kontakti#forma')
            ->assertSessionHas('inquiry_sent');

        $this->assertSame(1, Inquiry::query()->count());
        Http::assertSent(fn (Request $request) => $request['secret'] === 'v3-secret' && $request['response'] === 'v3-token');
    }

    #[Test]
    public function a_low_score_asks_for_the_checkbox_and_keeps_the_input(): void
    {
        Http::fake([self::VERIFY_URL => Http::response(['success' => true, 'action' => 'inquiry', 'score' => 0.2])]);

        $this->from('/kontakti')->post('/kontakti', $this->validData())
            ->assertRedirect('/kontakti#forma')
            ->assertSessionHasErrors('recaptcha')
            ->assertSessionHas('recaptcha_challenge', true);

        $this->assertSame(0, Inquiry::query()->count());

        $page = $this->followingRedirects()->from('/kontakti')->post('/kontakti', $this->validData());
        $page->assertSee('data-recaptcha-challenge data-sitekey="v2-site"', false);
        $page->assertSee('Моля, потвърдете, че не сте робот, и изпратете отново.');
        $page->assertSee('value="Мария Иванова"', false);
        $page->assertDontSee('data-recaptcha-v3=', false);
    }

    #[Test]
    public function a_token_for_another_action_counts_as_a_failed_check(): void
    {
        Http::fake([self::VERIFY_URL => Http::response(['success' => true, 'action' => 'login', 'score' => 0.9])]);

        $this->from('/kontakti')->post('/kontakti', $this->validData())->assertSessionHasErrors('recaptcha');

        $this->assertSame(0, Inquiry::query()->count());
    }

    #[Test]
    public function a_solved_checkbox_sends_the_inquiry(): void
    {
        Http::fake([self::VERIFY_URL => Http::response(['success' => true])]);

        $this->from('/kontakti')->post('/kontakti', $this->validData(['recaptcha_token' => '', 'g-recaptcha-response' => 'v2-token']))
            ->assertSessionHas('inquiry_sent');

        $this->assertSame(1, Inquiry::query()->count());
        Http::assertSent(fn (Request $request) => $request['secret'] === 'v2-secret' && $request['response'] === 'v2-token');
    }

    #[Test]
    public function a_failed_checkbox_keeps_the_challenge(): void
    {
        Http::fake([self::VERIFY_URL => Http::response(['success' => false])]);

        $this->from('/kontakti')->post('/kontakti', $this->validData(['g-recaptcha-response' => 'bad', 'recaptcha_challenge' => '1']))
            ->assertSessionHasErrors('recaptcha')
            ->assertSessionHas('recaptcha_challenge', true);

        $this->assertSame(0, Inquiry::query()->count());
    }

    #[Test]
    public function an_unreachable_google_falls_back_to_the_checkbox(): void
    {
        Http::fake([self::VERIFY_URL => Http::failedConnection()]);

        $this->from('/kontakti')->post('/kontakti', $this->validData())
            ->assertSessionHasErrors('recaptcha')
            ->assertSessionHas('recaptcha_challenge', true);
    }

    #[Test]
    public function without_keys_the_form_skips_recaptcha(): void
    {
        config(['decorron.recaptcha.v3_site_key' => null, 'decorron.recaptcha.v3_secret_key' => null]);
        Http::fake();

        $this->get('/kontakti')->assertDontSee('recaptcha', false);
        $this->from('/kontakti')->post('/kontakti', $this->validData())->assertSessionHas('inquiry_sent');

        Http::assertNothingSent();
    }
}
