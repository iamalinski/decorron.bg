<section class="section section--over-hero" id="rabota" aria-labelledby="rabota-zaglavie">
    <div class="container-site">
        <x-section-heading script="истории в детайли" eyebrow="Нашата работа" :title="$home->work_title ?: 'Събития, които подредихме'" id="rabota-zaglavie">
            {{ $home->work_intro }}
        </x-section-heading>

        @if ($projects->isNotEmpty())
            <div class="grid-cards">
                @foreach ($projects as $project)
                    <x-project-card :project="$project" />
                @endforeach
            </div>
        @endif

        <div class="btn-row btn-row--center" style="margin-top: clamp(64px, 8vw, 104px); flex-direction: column; gap: 20px" data-reveal>
            <a class="round-link" href="{{ route('portfolio.index') }}">
                <span class="round-link__circle" aria-hidden="true"><x-glyph name="arrow-up-right" /></span>
                <span class="round-link__label">Виж портфолиото</span>
            </a>
            @if ($settings->instagram_url || $settings->tiktok_url)
                <p class="text-soft" style="font-style: italic; font-weight: 400; text-align: center">
                    Още кадри от последните ни събития публикуваме в
                    @if ($settings->instagram_url)<a href="{{ $settings->instagram_url }}" rel="noopener" target="_blank">Instagram</a>@endif
                    @if ($settings->instagram_url && $settings->tiktok_url) и @endif
                    @if ($settings->tiktok_url)<a href="{{ $settings->tiktok_url }}" rel="noopener" target="_blank">TikTok</a>@endif.
                </p>
            @endif
        </div>
    </div>
</section>
