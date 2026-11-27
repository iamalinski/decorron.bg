@props(['product' => null, 'headingId' => 'forma-zaglavie'])
@php
    $fields = ['name', 'phone', 'email', 'event_type', 'event_date', 'place', 'product', 'message', 'consent'];
    $err = fn (string $f) => $errors->has($f);
    $describedBy = fn (string $f, ?string $hint = null) => trim(($hint ? $hint.' ' : '').($errors->has($f) ? 'greshka-'.$f : '')) ?: null;
@endphp
<div id="forma" class="contact-form">
    @if (session('inquiry_sent'))
        <div class="alert alert--success" role="status" tabindex="-1" data-form-success>
            <x-glyph name="check" />
            <div>
                <p class="alert__title">Благодарим ви, запитването е изпратено.</p>
                <p>Ще се свържем с вас до един работен ден. Изпратихме ви и потвърждение по имейл.</p>
            </div>
        </div>
    @else
        <form class="form" method="post" action="{{ route('contact.store') }}" novalidate data-inquiry-form aria-labelledby="{{ $headingId }}">
            @csrf
            <input type="hidden" name="ts" value="{{ encrypt(time()) }}">
            <div class="hp-field" aria-hidden="true">
                <label for="website">Уебсайт</label>
                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
            </div>

            @if ($errors->any())
                <div class="alert alert--error" role="alert" data-form-errors>
                    <x-glyph name="alert" />
                    <div>
                        <p class="alert__title">Моля, проверете отбелязаните полета.</p>
                    </div>
                </div>
            @endif

            <div class="form__row form__row--2">
                <div @class(['field', 'field--invalid' => $err('name')])>
                    <label class="field__label" for="f-name">Име<span class="req" aria-hidden="true">*</span></label>
                    <input class="field__control" id="f-name" name="name" type="text" autocomplete="name" required maxlength="120"
                           value="{{ old('name') }}" @if ($err('name')) aria-invalid="true" @endif @if ($describedBy('name')) aria-describedby="{{ $describedBy('name') }}" @endif>
                    @error('name')<p class="field__error" id="greshka-name"><x-glyph name="alert" />{{ $message }}</p>@enderror
                </div>
                <div @class(['field', 'field--invalid' => $err('phone')])>
                    <label class="field__label" for="f-phone">Телефон<span class="req" aria-hidden="true">*</span></label>
                    <input class="field__control" id="f-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required maxlength="40"
                           value="{{ old('phone') }}" @if ($err('phone')) aria-invalid="true" @endif @if ($describedBy('phone')) aria-describedby="{{ $describedBy('phone') }}" @endif>
                    @error('phone')<p class="field__error" id="greshka-phone"><x-glyph name="alert" />{{ $message }}</p>@enderror
                </div>
            </div>

            <div @class(['field', 'field--invalid' => $err('email')])>
                <label class="field__label" for="f-email">Имейл<span class="req" aria-hidden="true">*</span></label>
                <input class="field__control" id="f-email" name="email" type="email" inputmode="email" autocomplete="email" required maxlength="190"
                       value="{{ old('email') }}" @if ($err('email')) aria-invalid="true" @endif @if ($describedBy('email')) aria-describedby="{{ $describedBy('email') }}" @endif>
                @error('email')<p class="field__error" id="greshka-email"><x-glyph name="alert" />{{ $message }}</p>@enderror
            </div>

            <div class="form__row form__row--2">
                <div @class(['field', 'field--invalid' => $err('event_type')])>
                    <label class="field__label" for="f-event-type">Вид на събитието</label>
                    <select class="field__control" id="f-event-type" name="event_type" @if ($err('event_type')) aria-invalid="true" aria-describedby="greshka-event_type" @endif>
                        <option value="">Изберете…</option>
                        @foreach (config('decorron.inquiry_event_types') as $type)
                            <option value="{{ $type }}" @selected(old('event_type') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                    @error('event_type')<p class="field__error" id="greshka-event_type"><x-glyph name="alert" />{{ $message }}</p>@enderror
                </div>
                <div @class(['field', 'field--invalid' => $err('event_date')])>
                    <label class="field__label" for="f-event-date">Дата на събитието</label>
                    <input class="field__control" id="f-event-date" name="event_date" type="date" min="{{ now()->toDateString() }}"
                           value="{{ old('event_date') }}" @if ($err('event_date')) aria-invalid="true" aria-describedby="greshka-event_date" @endif>
                    @error('event_date')<p class="field__error" id="greshka-event_date"><x-glyph name="alert" />{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="form__row form__row--2">
                <div @class(['field', 'field--invalid' => $err('place')])>
                    <label class="field__label" for="f-place">Град / място</label>
                    <input class="field__control" id="f-place" name="place" type="text" autocomplete="address-level2" maxlength="190"
                           value="{{ old('place') }}" @if ($err('place')) aria-invalid="true" aria-describedby="greshka-place" @endif>
                    @error('place')<p class="field__error" id="greshka-place"><x-glyph name="alert" />{{ $message }}</p>@enderror
                </div>
                {{-- Only shown when the visitor comes from a product page (QR code in the printed catalogue). --}}
                @if ($product || filled(old('product')))
                    <div @class(['field', 'field--invalid' => $err('product')])>
                        <label class="field__label" for="f-product">Продукт</label>
                        <input class="field__control" id="f-product" name="product" type="text" maxlength="190" autocomplete="off"
                               value="{{ old('product', $product?->name) }}" @if ($err('product')) aria-invalid="true" aria-describedby="greshka-product" @endif>
                        @error('product')<p class="field__error" id="greshka-product"><x-glyph name="alert" />{{ $message }}</p>@enderror
                    </div>
                @endif
            </div>

            <div @class(['field', 'field--invalid' => $err('message')])>
                <label class="field__label" for="f-message">Съобщение<span class="req" aria-hidden="true">*</span></label>
                <p class="field__hint" id="f-message-hint">Разкажете ни за повода, броя гости и желаните цветове.</p>
                <textarea class="field__control" id="f-message" name="message" rows="6" required maxlength="5000"
                          aria-describedby="{{ $describedBy('message', 'f-message-hint') }}" @if ($err('message')) aria-invalid="true" @endif>{{ old('message') }}</textarea>
                @error('message')<p class="field__error" id="greshka-message"><x-glyph name="alert" />{{ $message }}</p>@enderror
            </div>

            <div @class(['checkbox-wrap', 'field--invalid' => $err('consent')])>
                <label class="checkbox" for="f-consent">
                    <input id="f-consent" name="consent" type="checkbox" value="1" required @checked(old('consent'))
                           @if ($err('consent')) aria-invalid="true" aria-describedby="greshka-consent" @endif>
                    <span class="checkbox__label">Съгласен/на съм личните ми данни да бъдат обработени, за да получа отговор на запитването, съгласно <a href="{{ route('policy.privacy') }}">политиката за поверителност</a>.<span class="req" aria-hidden="true">*</span></span>
                </label>
                @error('consent')<p class="field__error" id="greshka-consent"><x-glyph name="alert" />{{ $message }}</p>@enderror
            </div>

            @if (config('decorron.turnstile.site_key'))
                <div class="cf-turnstile" data-sitekey="{{ config('decorron.turnstile.site_key') }}" data-language="bg"></div>
                @push('overlays')
                    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer nonce="{{ Vite::cspNonce() }}"></script>
                @endpush
            @endif

            <div>
                <button type="submit" class="btn" data-submit>
                    <span data-submit-label>Изпрати запитването</span>
                    <x-glyph name="chevron" />
                </button>
                <p class="field__hint" style="margin-top: 14px">Полетата със * са задължителни.</p>
            </div>
        </form>
    @endif
</div>
