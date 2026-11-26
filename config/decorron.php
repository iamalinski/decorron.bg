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
    | Minimum seconds between rendering the contact form and submitting it.
    */
    'form_min_seconds' => (int) env('DECORRON_FORM_MIN_SECONDS', 3),

    /*
    | Inquiry submissions allowed per minute and IP (hourly limit is 4×).
    */
    'inquiry_rate_per_minute' => (int) env('DECORRON_INQUIRY_RATE', 3),

    'turnstile' => [
        'site_key' => env('TURNSTILE_SITE_KEY'),
        'secret_key' => env('TURNSTILE_SECRET_KEY'),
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
    'projects_per_page' => 9,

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
