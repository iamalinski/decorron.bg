@php
    $roman = ['I', 'II', 'III', 'IV', 'V', 'VI'];
@endphp
<section class="section" id="za-nas" aria-labelledby="za-nas-zaglavie">
    <x-ornament name="sprig" class="ornament--corner ornament--hide-sm" style="left: 2%; bottom: 48px; width: 200px;" />
    <div class="container-site">
        <div class="about__grid">
            <div>
                <x-section-heading eyebrow="Студио Decorron" :center="false" :title="$home->about_title ?: 'Студио за декорация с усет към детайла'" id="za-nas-zaglavie" />
                <div class="prose-site" data-reveal>
                    {!! \App\Support\Html::paragraphs($home->about_text) !!}
                </div>

                @if (! empty($home->facts))
                    <dl class="facts" data-reveal>
                        @foreach ($home->facts as $fact)
                            <div>
                                <dt>{{ $fact['label'] ?? '' }}</dt>
                                <dd>{{ $fact['value'] ?? '' }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @endif
            </div>

            <figure class="manager">
                @if ($home->manager_photo)
                    <div class="mat mat--tilt-right">
                        <div class="frame frame--natural" data-reveal="image">
                            <x-picture :path="$home->manager_photo" :alt="$home->manager_photo_alt ?: $home->manager_name" sizes="(min-width: 64rem) 420px, 90vw" />
                        </div>
                    </div>
                @endif
                <figcaption class="manager" data-reveal>
                    @if ($home->manager_quote)
                        <blockquote class="manager__quote">„{{ trim($home->manager_quote, '„“"') }}“</blockquote>
                    @endif
                    <div>
                        <p class="manager__name">{{ $home->manager_name ?: 'Вероника Алинска' }}</p>
                        <p class="manager__role">{{ $home->manager_role ?: 'Управител и декоратор' }}</p>
                    </div>
                </figcaption>
            </figure>
        </div>
    </div>
</section>

@if (! empty($home->process) || $testimonials->isNotEmpty())
    <section class="section surface-dark" aria-labelledby="protses-zaglavie">
        <div class="container-site">
            @if (! empty($home->process))
                <x-section-heading eyebrow="Как работим" :title="$home->process_title ?: 'От идеята до последния балон'" id="protses-zaglavie" />
                <ol class="process__list">
                    @foreach ($home->process as $step)
                        <li class="process__item" data-reveal>
                            <span class="process__num" aria-hidden="true">— {{ $roman[$loop->index] ?? $loop->iteration }} —</span>
                            <h3 class="process__title">{{ $step['title'] ?? '' }}</h3>
                            <p class="process__text">{{ $step['text'] ?? '' }}</p>
                        </li>
                    @endforeach
                </ol>
            @endif

            @if ($testimonials->isNotEmpty())
                <div class="testimonials">
                    <x-section-heading eyebrow="Отзиви" :title="$home->testimonials_title ?: 'Какво казват клиентите ни'" level="h3" />
                    <div class="testimonials__grid">
                        @foreach ($testimonials as $testimonial)
                            @unless ($loop->first)
                                {{-- Separates the stacked testimonials on phones and tablets; desktop columns use vertical lines. --}}
                                <div class="divider testimonials__divider" aria-hidden="true"><x-glyph name="sparkle" /></div>
                            @endunless
                            <figure class="testimonial" data-reveal>
                                <blockquote>„{{ trim($testimonial->text, '„“"') }}“</blockquote>
                                <figcaption>
                                    <strong>{{ $testimonial->name }}</strong>
                                    @if ($testimonial->event_type)<span>{{ $testimonial->event_type }}</span>@endif
                                </figcaption>
                            </figure>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endif
