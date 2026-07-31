<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/',         [PageController::class, 'home'])     ->name('home');
Route::get('/shop',     [PageController::class, 'shop'])     ->name('shop');

Route::get('/product/{slug}', [PageController::class, 'product'])
    ->name('product.show')
    ->where('slug', '[a-z0-9-]+');

Route::get('/about',    [PageController::class, 'about'])    ->name('about');
Route::get('/delivery', [PageController::class, 'delivery']) ->name('delivery');
Route::get('/faq',      [PageController::class, 'faq'])      ->name('faq');
Route::get('/contact',  [PageController::class, 'contact'])  ->name('contact');

Route::get('/blog',         [PageController::class, 'blogIndex']) ->name('blog.index');
Route::get('/blog/{slug}',  [PageController::class, 'blogShow'])
    ->name('blog.show')
    ->where('slug', '[a-z0-9-]+');

// SEO
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt',  [PageController::class, 'robots'])->name('robots');
