<section class="section section--linen" id="za-nas" aria-labelledby="za-nas-zaglavie">
    <x-ornament name="sprig" class="ornament--corner ornament--hide-sm" style="left: 2%; bottom: 40px; width: 200px;" />
    <div class="container-site">
        <div class="about__grid">
            <div>
                <x-section-heading eyebrow="За нас" :title="$home->about_title ?: 'Студио за декорация с усет към детайла'" id="za-nas-zaglavie" />
                <div class="prose-site text-soft" data-reveal>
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
                    <div class="frame frame--4x5 frame--arch" data-reveal="image">
                        <x-picture :path="$home->manager_photo" :alt="$home->manager_photo_alt ?: $home->manager_name" sizes="(min-width: 80rem) 500px, (min-width: 64rem) 40vw, 100vw" />
                    </div>
                @endif
                <figcaption class="manager" data-reveal>
                    @if ($home->manager_quote)
                        <blockquote class="manager__quote">„{{ trim($home->manager_quote, '„“"') }}“</blockquote>
                    @endif
                    <div>
                        <p class="manager__name">{{ $home->manager_name ?: 'Вероника Алинска' }}</p>
                        <p class="manager__role">{{ $home->manager_role ?: 'Управител и дизайнер' }}</p>
                    </div>
                </figcaption>
            </figure>
        </div>

        @if (! empty($home->process))
            <div class="process">
                <x-section-heading eyebrow="Как работим" :title="$home->process_title ?: 'От идеята до последния балон'" level="h3" />
                <ol class="process__list">
                    @foreach ($home->process as $step)
                        <li class="process__item" data-reveal>
                            <span class="process__num" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <h4 class="process__title">{{ $step['title'] ?? '' }}</h4>
                            <p class="process__text">{{ $step['text'] ?? '' }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        @endif

        @if ($testimonials->isNotEmpty())
            <div class="testimonials">
                <x-section-heading eyebrow="Отзиви" :title="$home->testimonials_title ?: 'Какво казват клиентите ни'" level="h3" />
                <div class="grid-cards testimonials__grid">
                    @foreach ($testimonials as $testimonial)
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
