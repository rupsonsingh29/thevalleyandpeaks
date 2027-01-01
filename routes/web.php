<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SitemapController;
use App\Models\Page;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::get('/services', [HomeController::class, 'underConstruction'])->name('under-construction');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('destinations')->name('destinations.')->group(function () {
    Route::get('/', [DestinationController::class, 'index'])->name('index');
    Route::get('/nepal', [DestinationController::class, 'nepal'])->name('nepal');
    Route::get('/international', [DestinationController::class, 'international'])->name('international');
    Route::get('/international/{continent}', [DestinationController::class, 'continent'])->name('continent');
    Route::get('/{destination:slug}', [DestinationController::class, 'show'])->name('show');
});

Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::get('/category/{category:slug}', [BlogController::class, 'category'])->name('category');
    Route::get('/{article:slug}', [BlogController::class, 'show'])->name('show');
});

Route::prefix('packages')->name('packages.')->group(function () {
    Route::get('/', [PackageController::class, 'index'])->name('index');
    Route::get('/{package:slug}', [PackageController::class, 'show'])->name('show');
    Route::post('/{package:slug}/book', [BookingController::class, 'store'])
        ->middleware('throttle:5,1')->name('book');
});

// Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
// Route::get('/packages/{package:slug}', [PackageController::class, 'show'])->name('packages.show');
// Route::post('/packages/{package:slug}/book', [BookingController::class, 'store'])
//     ->middleware('throttle:5,1')->name('packages.book');

// Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/about', fn () => app(PageController::class)->show(
    Page::where('slug', 'about-us')->firstOrFail()
))->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store');
Route::post('/newsletter/subscribe', [NewsletterController::class, 'store'])->name('newsletter.subscribe');

Route::get('/privacy-policy', fn () => app(PageController::class)->show(
    Page::where('slug', 'privacy-policy')->firstOrFail()
))->name('privacy');
Route::get('/terms-and-conditions', fn () => app(PageController::class)->show(
    Page::where('slug', 'terms-and-conditions')->firstOrFail()
))->name('terms');
Route::get('/disclaimer', fn () => app(PageController::class)->show(
    Page::where('slug', 'disclaimer')->firstOrFail()
))->name('disclaimer');
Route::get('/affiliate-disclosure', fn () => app(PageController::class)->show(
    Page::where('slug', 'affiliate-disclosure')->firstOrFail()
))->name('affiliate');
