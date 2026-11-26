<section class="section" id="rabota" aria-labelledby="rabota-zaglavie">
    <div class="container-site">
        <x-section-heading eyebrow="Нашата работа" :title="$home->work_title ?: 'Събития, които подредихме'" id="rabota-zaglavie">
            {{ $home->work_intro }}
        </x-section-heading>

        @if ($projects->isNotEmpty())
            <div class="grid-cards">
                @foreach ($projects as $project)
                    <x-project-card :project="$project" />
                @endforeach
            </div>
        @endif

        <div class="btn-row" style="margin-top: clamp(40px, 5vw, 56px)">
            <a class="btn btn--outline" href="{{ route('portfolio.index') }}">Виж портфолиото</a>
        </div>
        @if ($settings->instagram_url || $settings->tiktok_url)
            <p class="text-soft" style="margin-top: 20px">
                Още кадри от последните ни събития публикуваме в
                @if ($settings->instagram_url)<a href="{{ $settings->instagram_url }}" rel="noopener" target="_blank">Instagram</a>@endif
                @if ($settings->instagram_url && $settings->tiktok_url) и @endif
                @if ($settings->tiktok_url)<a href="{{ $settings->tiktok_url }}" rel="noopener" target="_blank">TikTok</a>@endif.
            </p>
        @endif
    </div>
</section>
