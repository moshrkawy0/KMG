<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\TractorController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\CatalogueController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\AgriculturalActivitiesController;
use App\Models\Page;

// ===== Home =====
Route::get('/', [HomeController::class, 'index'])->name('home');

// ===== Catalogue =====
Route::prefix('catalogue')->name('catalogue.')->group(function () {
    Route::get('/', [CatalogueController::class, 'index'])->name('index');
    Route::get('/{category:slug}', [CatalogueController::class, 'category'])->name('category');
    Route::get('/{category:slug}/{brand:slug}', [CatalogueController::class, 'brand'])->name('brand');
    Route::get('/{category:slug}/{brand:slug}/{type:slug}/{model:slug}', [CatalogueController::class, 'model'])->name('model');
});

// ===== Tractors =====
Route::prefix('tractors')->name('tractors.')->group(function () {
    Route::get('/', [TractorController::class, 'index'])->name('index');
    Route::get('/catalog', [TractorController::class, 'catalog'])->name('catalog');
    Route::get('/catalog/{model:slug}', [TractorController::class, 'catalogShow'])->name('catalog.show');
    Route::get('/{brand:slug}', [TractorController::class, 'brand'])->name('brand');
    Route::get('/{brand:slug}/{type:slug}', [TractorController::class, 'type'])->name('type');
    Route::get('/{brand:slug}/{type:slug}/{model:slug}', [TractorController::class, 'show'])->name('show');
});

// ===== Shop =====
Route::prefix('shop')->name('shop.')->group(function () {
    Route::get('/', [ShopController::class, 'index'])->name('index');
    Route::get('/{sparePart:slug}', [ShopController::class, 'show'])->name('show');
});

// ===== Cart =====
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add', [CartController::class, 'add'])->name('add');
    Route::delete('/remove/{id}', [CartController::class, 'remove'])->name('remove');
    Route::delete('/clear', [CartController::class, 'clear'])->name('clear');
});

// ===== Orders =====
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

// ===== Compare =====
Route::prefix('compare')->name('compare.')->group(function () {
    Route::get('/', [CompareController::class, 'index'])->name('index');
    Route::post('/add/{model:slug}', [CompareController::class, 'add'])->name('add');
    Route::delete('/remove/{model:slug}', [CompareController::class, 'remove'])->name('remove');
    Route::delete('/clear', [CompareController::class, 'clear'])->name('clear');
});

// ===== Blog / Resources =====
Route::get('/resources', [BlogController::class, 'index'])->name('blog.index');
Route::get('/resources/{slug}', [BlogController::class, 'show'])->name('blog.show');

// ===== Agricultural Activities (link: Informative) =====
Route::get('/agricultural-activities', [AgriculturalActivitiesController::class, 'show'])
    ->name('agricultural-activities');

// ===== Static Pages via Page model =====
Route::get('/about-us', function () {
    $page = Page::where('slug', 'about-us')->firstOrFail();
    return view('pages.about', compact('page'));
})->name('about-us');

Route::get('/about-sobek', function () {
    $page = Page::where('slug', 'about-sobek')->firstOrFail();
    return view('pages.about-sobek', compact('page'));
})->name('about-sobek');

Route::get('/service-warranty', function () {
    $page = Page::where('slug', 'service-warranty')->firstOrFail();
    return view('pages.service-warranty', compact('page'));
})->name('service-warranty');

Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');

// ===== Language Switcher =====
use App\Http\Controllers\LanguageController;

Route::get('/language/{locale}', [LanguageController::class, 'switch'])
    ->name('language.switch');

// ===== Products Routes =====
use App\Http\Controllers\ProductController;

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');

// ===== About (controller-based) =====
use App\Http\Controllers\AboutController;

Route::get('/about-us', [AboutController::class, 'index'])->name('about.index');
Route::get('/about-us', [AboutController::class, 'index'])->name('about-us');

// ===== Contact Page (الجديدة) =====
use App\Http\Controllers\ContactPageController;

Route::get('/contact', [ContactPageController::class, 'show'])
    ->name('contact.page');
