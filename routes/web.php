<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\ContactAdminController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SearchAdminController;

Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/cari', [FrontendController::class, 'search'])->name('search');
Route::get('/layanan', [FrontendController::class, 'services'])->name('services.index');
Route::get('/layanan/{slug}', [FrontendController::class, 'service'])->name('services.show');
Route::get('/artikel', [FrontendController::class, 'articles'])->name('articles.index');
Route::get('/artikel/{slug}', [FrontendController::class, 'article'])->name('articles.show');
Route::get('/berita', [FrontendController::class, 'news'])->name('news.index');
Route::get('/berita/{slug}', [FrontendController::class, 'newsDetail'])->name('news.show');
Route::get('/hubungi-kami', [FrontendController::class, 'contact'])->name('contact');
Route::post('/hubungi-kami', [ContactController::class, 'store'])->name('contact.store');
Route::post('/pesanan', [ContactController::class, 'storeBooking'])->name('booking.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');

    Route::middleware('role.admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/cari', [SearchAdminController::class, 'index'])->name('search');

        Route::get('/layanan', [ContentController::class, 'index'])->defaults('type', 'services')->name('services.index');
        Route::get('/layanan/create', [ContentController::class, 'create'])->defaults('type', 'services')->name('services.create');
        Route::post('/layanan', [ContentController::class, 'store'])->defaults('type', 'services')->name('services.store');
        Route::get('/layanan/{id}/edit', [ContentController::class, 'edit'])->defaults('type', 'services')->name('services.edit');
        Route::put('/layanan/{id}', [ContentController::class, 'update'])->defaults('type', 'services')->name('services.update');
        Route::delete('/layanan/{id}', [ContentController::class, 'destroy'])->defaults('type', 'services')->name('services.destroy');

        foreach (['articles' => 'artikel', 'news' => 'berita'] as $type => $url) {
            Route::get("/{$url}", [ContentController::class, 'index'])->defaults('type', $type)->name("{$type}.index");
            Route::get("/{$url}/create", [ContentController::class, 'create'])->defaults('type', $type)->name("{$type}.create");
            Route::post("/{$url}", [ContentController::class, 'store'])->defaults('type', $type)->name("{$type}.store");
            Route::get("/{$url}/{id}/edit", [ContentController::class, 'edit'])->defaults('type', $type)->name("{$type}.edit");
            Route::put("/{$url}/{id}", [ContentController::class, 'update'])->defaults('type', $type)->name("{$type}.update");
            Route::delete("/{$url}/{id}", [ContentController::class, 'destroy'])->defaults('type', $type)->name("{$type}.destroy");
        }

        Route::get('/pesan', [ContactAdminController::class, 'index'])->name('contacts.index');
        Route::patch('/pesan/{contact}', [ContactAdminController::class, 'update'])->name('contacts.update');
        Route::delete('/pesan/{contact}', [ContactAdminController::class, 'destroy'])->name('contacts.destroy');
        Route::get('/pengaturan', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/pengaturan', [SettingController::class, 'update'])->name('settings.update');
    });
});

