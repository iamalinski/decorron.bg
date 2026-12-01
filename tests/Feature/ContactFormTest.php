<?php

namespace Tests\Feature;

use App\Mail\InquiryConfirmation;
use App\Mail\InquiryReceived;
use App\Models\Inquiry;
use App\Models\Product;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\Test;

class ContactFormTest extends SeededTestCase
{
    /** @return array<string, mixed> */
    private function validData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Мария Иванова',
            'phone' => '+359 888 123 456',
            'email' => 'maria@example.com',
            'event_type' => 'Кръщене',
            'event_date' => now()->addMonth()->toDateString(),
            'place' => 'Велико Търново',
            'product' => '',
            'message' => 'Здравейте, търсим декорация за кръщене за около 40 гости.',
            'consent' => '1',
            'website' => '',
            'ts' => encrypt(time() - 30),
        ], $overrides);
    }

    #[Test]
    public function empty_form_shows_bulgarian_errors_and_keeps_input(): void
    {
        $response = $this->from('/kontakti')->post('/kontakti', ['name' => 'Мария', 'ts' => encrypt(time() - 30)]);

        $response->assertRedirect('/kontakti#forma');
        $response->assertSessionHasErrors(['phone', 'email', 'message', 'consent']);

        $errors = session('errors')->getBag('default');
        $this->assertSame('Моля, въведете телефон за връзка.', $errors->first('phone'));
        $this->assertSame('Необходимо е съгласие с политиката за поверителност.', $errors->first('consent'));

        $page = $this->followingRedirects()->from('/kontakti')->post('/kontakti', ['name' => 'Мария', 'ts' => encrypt(time() - 30)]);
        $page->assertSee('value="Мария"', false);
        $page->assertSee('Моля, въведете телефон за връзка.');
        $page->assertSee('aria-invalid="true"', false);
        $page->assertSee('aria-describedby="greshka-phone"', false);
        $this->assertSame(0, Inquiry::query()->count());
    }

    #[Test]
    public function valid_submission_is_stored_and_emails_are_sent(): void
    {
        Mail::fake();
        $product = Product::query()->first();

        $response = $this->from('/kontakti')->post('/kontakti', $this->validData(['product' => $product->name]));

        $response->assertRedirect('/kontakti#forma');
        $response->assertSessionHas('inquiry_sent', true);

        $inquiry = Inquiry::query()->sole();
        $this->assertSame('Мария Иванова', $inquiry->name);
        $this->assertSame($product->id, $inquiry->product_id);
        $this->assertNotNull($inquiry->consent_at);
        $this->assertSame('new', $inquiry->status->value);

        Mail::assertSent(InquiryReceived::class, fn ($mail) => $mail->hasTo('office@decorron.bg'));
        Mail::assertSent(InquiryConfirmation::class, fn ($mail) => $mail->hasTo('maria@example.com'));

        $this->withSession(['inquiry_sent' => true])->get('/kontakti')
            ->assertSee('Благодарим ви, запитването е изпратено.')
            ->assertSee('noindex', false);
    }

    #[Test]
    public function a_mail_server_failure_still_saves_the_inquiry_and_thanks_the_visitor(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('Connection could not be established with host mail.decorron.bg'));

        $response = $this->from('/kontakti')->post('/kontakti', $this->validData());

        $response->assertRedirect('/kontakti#forma');
        $response->assertSessionHas('inquiry_sent', true);
        $this->assertSame('Мария Иванова', Inquiry::query()->sole()->name);
    }

    #[Test]
    public function honeypot_and_too_fast_submissions_are_silently_dropped(): void
    {
        Mail::fake();

        $this->from('/kontakti')->post('/kontakti', $this->validData(['website' => 'http://spam.example']))->assertRedirect();
        $this->from('/kontakti')->post('/kontakti', $this->validData(['ts' => encrypt(time())]))->assertRedirect();
        $this->from('/kontakti')->post('/kontakti', $this->validData(['ts' => 'invalid']))->assertRedirect();

        $this->assertSame(0, Inquiry::query()->count());
        Mail::assertNothingSent();
        Mail::assertNothingQueued();
    }

    #[Test]
    public function submissions_are_rate_limited(): void
    {
        Mail::fake();

        for ($i = 0; $i < 3; $i++) {
            $this->from('/kontakti')->post('/kontakti', $this->validData())->assertRedirect();
        }
        $this->from('/kontakti')->post('/kontakti', $this->validData())->assertStatus(429);
    }

    #[Test]
    public function emails_render_in_bulgarian(): void
    {
        $inquiry = Inquiry::query()->create([
            'name' => 'Петър Петров', 'phone' => '0888123456', 'email' => 'p@example.com',
            'message' => 'Търсим сватбена арка.', 'consent_at' => now(),
        ]);

        $this->assertStringContainsString('Ново запитване от сайта', (new InquiryReceived($inquiry))->render());
        $this->assertStringContainsString('Благодарим ви за запитването', (new InquiryConfirmation($inquiry))->render());
    }
}
