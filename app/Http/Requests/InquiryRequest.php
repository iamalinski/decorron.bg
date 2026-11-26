<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class InquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'max:40', 'regex:/^[0-9+()\s\-\/.]{6,40}$/'],
            'email' => ['required', 'string', 'email:rfc', 'max:190'],
            'event_type' => ['nullable', 'string', Rule::in(config('decorron.inquiry_event_types'))],
            'event_date' => ['nullable', 'date', 'after_or_equal:today'],
            'place' => ['nullable', 'string', 'max:190'],
            'product' => ['nullable', 'string', 'max:190'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'consent' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'име',
            'phone' => 'телефон',
            'email' => 'имейл',
            'event_type' => 'вид на събитието',
            'event_date' => 'дата на събитието',
            'place' => 'град / място',
            'product' => 'продукт',
            'message' => 'съобщение',
            'consent' => 'съгласие',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Моля, въведете вашето име.',
            'phone.required' => 'Моля, въведете телефон за връзка.',
            'phone.regex' => 'Моля, въведете валиден телефонен номер.',
            'email.required' => 'Моля, въведете имейл адрес.',
            'email.email' => 'Моля, въведете валиден имейл адрес, например ime@primer.bg.',
            'event_date.after_or_equal' => 'Датата на събитието не може да е в миналото.',
            'message.required' => 'Моля, разкажете ни накратко за събитието.',
            'message.min' => 'Съобщението трябва да е поне :min символа.',
            'consent.accepted' => 'Необходимо е съгласие с политиката за поверителност.',
        ];
    }

    /**
     * Returns true when the submission looks automated (honeypot filled or sent too fast).
     */
    public function isSpam(): bool
    {
        if (filled($this->input('website'))) {
            return true;
        }

        try {
            $started = (int) decrypt((string) $this->input('ts'));
        } catch (\Throwable) {
            $started = 0;
        }

        return $started === 0 || (time() - $started) < config('decorron.form_min_seconds');
    }

    protected function passedValidation(): void
    {
        $secret = config('decorron.turnstile.secret_key');
        if (! $secret) {
            return;
        }

        $response = Http::asForm()->timeout(5)->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
            'secret' => $secret,
            'response' => (string) $this->input('cf-turnstile-response'),
            'remoteip' => $this->ip(),
        ]);

        if (! $response->json('success')) {
            throw ValidationException::withMessages(['message' => 'Проверката срещу спам не беше успешна. Моля, опитайте отново.'])
                ->redirectTo($this->getRedirectUrl());
        }
    }

    protected function getRedirectUrl(): string
    {
        $previous = url()->previous();
        $base = strtok($previous, '#') ?: route('contact');

        return $base.'#forma';
    }
}
