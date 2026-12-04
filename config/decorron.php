<?php

return [

    /*
    | The public, canonical address of the site. Used for canonical tags,
    | structured data @ids and the sitemap, independent of the local APP_URL.
    */
    'public_url' => rtrim(env('DECORRON_PUBLIC_URL', 'https://decorron.bg'), '/'),

    /*
    | When true, requests are 301-redirected to https://{canonical host} (no www).
    | Enable in production only.
    */
    'force_canonical' => (bool) env('DECORRON_FORCE_CANONICAL', false),

    /*
    | GSAP ScrollSmoother on desktop devices with a fine pointer.
    */
    'smooth_scroll' => (bool) env('DECORRON_SMOOTH_SCROLL', true),

    /*
    | Home hero style: "brand" (neutral balloon garland photo, text on the left),
    | "green" (emerald and gold garland photo) or "balloons" (the centred hero with
    | outline balloons).
    */
    'hero' => env('DECORRON_HERO', 'brand'),

    /*
    | Matching garland photos behind the page intros and the call-to-action band.
    | Set false for the plain backgrounds.
    */
    'decor_photos' => (bool) env('DECORRON_DECOR_PHOTOS', true),

    /*
    | Minimum seconds between rendering the contact form and submitting it.
    */
    'form_min_seconds' => (int) env('DECORRON_FORM_MIN_SECONDS', 3),

    /*
    | Inquiry submissions allowed per minute and IP (hourly limit is 4×).
    */
    'inquiry_rate_per_minute' => (int) env('DECORRON_INQUIRY_RATE', 3),

    /*
    | Company details from the Commercial Register, shown in the footer and the
    | privacy policy (required by the Electronic Commerce Act and the GDPR).
    */
    'company' => [
        'name' => 'Декорон ЕООД',
        'eik' => '208923550',
        'address' => 'гр. Велико Търново 5000, ул. „Димитър Благоев“ № 10, вх. Д, ет. 6, ап. 20',
    ],

    /*
    | Google reCAPTCHA for the inquiry form: an invisible v3 check, then a v2 checkbox
    | only when the v3 score falls below min_score. Leave the v3 keys empty to disable.
    */
    'recaptcha' => [
        'v3_site_key' => env('RECAPTCHA_V3_SITE_KEY'),
        'v3_secret_key' => env('RECAPTCHA_V3_SECRET_KEY'),
        'v2_site_key' => env('RECAPTCHA_V2_SITE_KEY'),
        'v2_secret_key' => env('RECAPTCHA_V2_SECRET_KEY'),
        'min_score' => (float) env('RECAPTCHA_MIN_SCORE', 0.5),
    ],

    'admin' => [
        'email' => env('ADMIN_EMAIL', 'admin@decorron.bg'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    /*
    | Generate WebP/AVIF variants on save (disabled in the PHP test suite for speed).
    */
    'image_variants' => (bool) env('DECORRON_IMAGE_VARIANTS', true),

    'products_per_page' => 12,
    'projects_per_page' => 10,

    /*
    | Event types offered in the contact form select.
    */
    'inquiry_event_types' => [
        'Рожден ден',
        'Кръщене',
        'Сватба',
        'Абитуриентски бал',
        'Корпоративно събитие',
        'Бебешко парти',
        'Друго',
    ],
];
