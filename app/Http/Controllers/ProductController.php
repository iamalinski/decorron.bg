<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\SchemaService;
use App\Services\SeoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(string $slug, SeoService $seo, SchemaService $schema): View|RedirectResponse
    {
        $product = Product::findBySlugOrRedirect($slug);
        if (is_string($product)) {
            return redirect()->to($product, 301);
        }
        $product->load('category', 'projects');
        abort_unless($product->is_active && $product->category?->is_active, 404);

        $seo->title($product->meta_title ?: $product->name.' – '.$product->category->name)
            ->description($product->meta_description ?: $product->short_description ?: strip_tags((string) $product->description))
            ->image($product->og_image ?: $product->mainImage()['path'] ?? null)
            ->type('product')
            ->breadcrumbs([
                ['name' => 'Цени', 'url' => route('catalogue.index')],
                ['name' => $product->category->name, 'url' => $product->category->url()],
                ['name' => $product->name, 'url' => $product->url()],
            ]);

        $schema->product($product);

        $related = Product::query()->active()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->getKey())
            ->with('category')
            ->limit(3)
            ->get();

        return view('pages.product', [
            'product' => $product,
            'related' => $related,
            'projects' => $product->projects()->active()->limit(3)->get(),
        ]);
    }
}
