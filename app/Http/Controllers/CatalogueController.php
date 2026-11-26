<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\SchemaService;
use App\Services\SeoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CatalogueController extends Controller
{
    public function index(SeoService $seo, SchemaService $schema): View
    {
        $products = Product::query()->active()->with('category')->paginate(config('decorron.products_per_page'));
        abort_if($products->isEmpty() && $products->currentPage() > 1, 404);

        $title = 'Цени на декорация за събития';
        $seo->title($products->currentPage() > 1 ? $title.' – страница '.$products->currentPage() : $title)
            ->description('Цени на балонна декорация, арки, фото кътове и украса за рождени дни, кръщенета и сватби във Велико Търново. Всички цени са в евро.')
            ->breadcrumbs([['name' => 'Цени', 'url' => route('catalogue.index')]]);

        $schema->productList($products->getCollection(), $title);

        return view('pages.catalogue', [
            'category' => null,
            'categories' => Category::query()->active()->get(),
            'products' => $products,
            'heading' => $title,
            'intro' => 'Подбрахме най-търсените ни декорации с ориентировъчни цени. Всяка от тях може да бъде адаптирана по цвят, размер и тема на вашето събитие.',
        ]);
    }

    public function category(string $slug, SeoService $seo, SchemaService $schema): View|RedirectResponse
    {
        $category = Category::findBySlugOrRedirect($slug);
        if (is_string($category)) {
            return redirect()->to($category, 301);
        }
        abort_unless($category->is_active, 404);

        $products = $category->products()->getQuery()->active()->with('category')->paginate(config('decorron.products_per_page'));
        abort_if($products->isEmpty() && $products->currentPage() > 1, 404);

        $title = $category->meta_title ?: $category->name.' – цени';
        $seo->title($products->currentPage() > 1 ? $title.' – страница '.$products->currentPage() : $title)
            ->description($category->meta_description ?: $category->intro ?: $category->name.' от Decorron, Велико Търново. Вижте цените в евро и изпратете запитване.')
            ->image($category->og_image ?: $category->image)
            ->breadcrumbs([
                ['name' => 'Цени', 'url' => route('catalogue.index')],
                ['name' => $category->name, 'url' => $category->url()],
            ]);

        $schema->productList($products->getCollection(), $category->name);

        return view('pages.catalogue', [
            'category' => $category,
            'categories' => Category::query()->active()->get(),
            'products' => $products,
            'heading' => $category->name,
            'intro' => $category->intro,
        ]);
    }
}
