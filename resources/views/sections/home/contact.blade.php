<section class="section" id="kontakti" aria-labelledby="kontakti-zaglavie">
    <div class="container-site">
        <x-section-heading script="ще се радваме да ви чуем" eyebrow="Контакти" :title="$home->contact_title ?: 'Разкажете ни за вашето събитие'" id="kontakti-zaglavie">
            {{ $home->contact_intro }}
        </x-section-heading>
        <div class="contact__grid">
            <div class="form-card" data-reveal>
                <x-contact-form heading-id="kontakti-zaglavie" />
            </div>
            <x-contact-details data-reveal />
        </div>
    </div>
</section>
