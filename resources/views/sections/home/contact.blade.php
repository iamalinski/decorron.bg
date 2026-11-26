<section class="section" id="kontakti" aria-labelledby="kontakti-zaglavie">
    <div class="container-site">
        <div class="contact__grid">
            <div>
                <x-section-heading eyebrow="Контакти" :title="$home->contact_title ?: 'Разкажете ни за вашето събитие'" id="kontakti-zaglavie">
                    {{ $home->contact_intro }}
                </x-section-heading>
                <x-contact-form heading-id="kontakti-zaglavie" />
            </div>
            <x-contact-details />
        </div>
    </div>
</section>
