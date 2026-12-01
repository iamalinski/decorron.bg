<?php

namespace App\Http\Controllers;

use App\Http\Requests\InquiryRequest;
use App\Mail\InquiryConfirmation;
use App\Mail\InquiryReceived;
use App\Models\Inquiry;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Services\SchemaService;
use App\Services\SeoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class ContactController extends Controller
{
    public function show(Request $request, SeoService $seo, SchemaService $schema): View
    {
        $product = $request->filled('produkt')
            ? Product::query()->active()->where('slug', $request->query('produkt'))->first()
            : null;

        $seo->title('Контакти и запитване за декорация')
            ->description('Свържете се с Decorron във Велико Търново: изпратете запитване за декорация на рожден ден, кръщене, сватба или корпоративно събитие.')
            ->canonical(route('contact'))
            ->noindex((bool) session('inquiry_sent'))
            ->breadcrumbs([['name' => 'Контакти', 'url' => route('contact')]]);

        $schema->pageType('ContactPage');

        return view('pages.contact', ['product' => $product]);
    }

    public function store(InquiryRequest $request): RedirectResponse
    {
        $redirectBase = strtok(url()->previous(), '#') ?: route('contact');
        // Drop the "produkt" pre-fill on success so the form is clean after redirect.
        $redirectBase = preg_replace('/[?&]produkt=[^&#]*/', '', $redirectBase);

        if ($request->isSpam()) {
            // Pretend success to bots; nothing is stored or sent.
            return redirect()->to($redirectBase.'#forma')->with('inquiry_sent', true);
        }

        $data = $request->validated();
        $product = filled($data['product'] ?? null)
            ? Product::query()->where('slug', $data['product'])->orWhere('name', $data['product'])->first()
            : null;

        $inquiry = Inquiry::query()->create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'event_type' => $data['event_type'] ?? null,
            'event_date' => $data['event_date'] ?? null,
            'place' => $data['place'] ?? null,
            'product_id' => $product?->id,
            'product_name' => $product?->name ?? ($data['product'] ?? null),
            'message' => $data['message'],
            'consent_at' => now(),
            'ip' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 250),
        ]);

        $settings = SiteSetting::current();
        $to = $settings->notification_email ?: $settings->email ?: 'office@decorron.bg';

        // Sent right away (no queue worker on the hosting). The inquiry is already saved and
        // visible in the admin, so a mail server problem is logged instead of failing the form.
        try {
            Mail::to($to)->send(new InquiryReceived($inquiry));
            Mail::to($inquiry->email, $inquiry->name)->send(new InquiryConfirmation($inquiry));
        } catch (Throwable $exception) {
            report($exception);
        }

        return redirect()->to($redirectBase.'#forma')->with('inquiry_sent', true);
    }
}
