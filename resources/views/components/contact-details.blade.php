<aside {{ $attributes->class('contact-details') }} aria-label="Данни за контакт">
    <dl>
        @if ($settings->email)
            <div>
                <dt>Имейл</dt>
                <dd><a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a></dd>
            </div>
        @endif
        @if ($settings->phone)
            <div>
                <dt>Телефон</dt>
                <dd><a href="{{ $settings->phoneHref() }}">{{ $settings->phone }}</a></dd>
            </div>
        @endif
        <div>
            <dt>Град</dt>
            <dd>{{ $settings->city ?: 'Велико Търново' }}, България</dd>
        </div>
        @if ($settings->working_hours)
            <div>
                <dt>Работно време</dt>
                <dd>{{ $settings->working_hours }}</dd>
            </div>
        @endif
    </dl>
    <div>
        <p class="eyebrow" style="margin-bottom: 8px">Последвайте ни</p>
        <x-social-links />
    </div>
</aside>
