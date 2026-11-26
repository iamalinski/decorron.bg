{{-- One shared, accessible lightbox (native <dialog>: focus trap, Esc, focus restore). --}}
@once
    @push('overlays')
        <dialog class="lightbox" aria-label="Преглед на снимки" data-lightbox>
            <div class="lightbox__bar">
                <p class="lightbox__count" aria-live="polite" data-lightbox-count></p>
                <button type="button" data-lightbox-close>
                    <x-glyph name="close" />
                    <span>Затвори</span>
                </button>
            </div>
            <div class="lightbox__stage" data-lightbox-stage>
                <img class="lightbox__img" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="" width="1" height="1" data-lightbox-img>
            </div>
            <div>
                <p class="lightbox__caption" data-lightbox-caption></p>
                <div class="lightbox__nav">
                    <button type="button" data-lightbox-prev>
                        <x-glyph name="arrow-left" />
                        <span>Предишна</span>
                    </button>
                    <button type="button" data-lightbox-next>
                        <span>Следваща</span>
                        <x-glyph name="arrow-right" />
                    </button>
                </div>
            </div>
        </dialog>
    @endpush
@endonce
