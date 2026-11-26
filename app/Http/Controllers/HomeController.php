<?php

namespace App\Http\Controllers;

use App\Models\HomeContent;
use App\Models\Product;
use App\Models\Project;
use App\Models\Testimonial;
use App\Services\SchemaService;
use App\Services\SeoService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(SeoService $seo, SchemaService $schema): View
    {
        $home = HomeContent::current();

        $seo->title($home->meta_title ?: 'Декорация за събития във Велико Търново | Decorron', raw: true)
            ->description($home->meta_description)
            ->canonical(route('home'));

        $schema->localBusiness();

        return view('pages.home', [
            'home' => $home,
            'products' => Product::query()->active()->where('is_featured', true)->with('category')->limit(6)->get(),
            'projects' => Project::query()->active()->where('is_featured', true)->with('eventType')->limit(6)->get(),
            'testimonials' => Testimonial::query()->active()->limit(3)->get(),
        ]);
    }
}
