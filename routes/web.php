<?php

use App\Http\Controllers\CatalogueController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SeoFileController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/ceni', [CatalogueController::class, 'index'])->name('catalogue.index');
Route::get('/ceni/{slug}', [CatalogueController::class, 'category'])->name('catalogue.category');
Route::get('/produkt/{slug}', [ProductController::class, 'show'])->name('product.show');

Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/portfolio/{slug}', [PortfolioController::class, 'show'])->name('portfolio.show');

Route::get('/kontakti', [ContactController::class, 'show'])->name('contact');
Route::post('/kontakti', [ContactController::class, 'store'])
    ->middleware('throttle:inquiries')
    ->name('contact.store');

Route::get('/politika-za-poveritelnost', [PolicyController::class, 'privacy'])->name('policy.privacy');
Route::get('/politika-za-biskvitki', [PolicyController::class, 'cookies'])->name('policy.cookies');

Route::get('/sitemap.xml', [SeoFileController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoFileController::class, 'robots'])->name('robots');
