<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\HomepageSectionController;
use App\Http\Controllers\Admin\BreakingNewsController;
use App\Http\Controllers\Admin\AdvertisementController;
use App\Http\Controllers\Admin\EPaperController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\MediaTrashController;
use App\Http\Controllers\PublicNewsController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [PublicNewsController::class, 'home'])->name('home');
Route::get('/category/{slug}', [PublicNewsController::class, 'category'])->name('category.show');
Route::get('/news/{slug}', [PublicNewsController::class, 'details'])->name('news.show');
Route::get('/latest-news', [PublicNewsController::class, 'latest'])->name('news.latest');
Route::get('/popular-news', [PublicNewsController::class, 'popular'])->name('news.popular');
Route::get('/search', [PublicNewsController::class, 'search'])->middleware('throttle:30,1')->name('search');
Route::get('/epaper', [PublicNewsController::class, 'epaper'])->name('epaper');
Route::get('/about', [PublicNewsController::class, 'about'])->name('about');
Route::get('/contact', [PublicNewsController::class, 'contact'])->name('contact');
Route::get('/sitemap.xml', [PublicNewsController::class, 'sitemap'])->name('sitemap');

Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('settings', [SettingsController::class, 'update']);
    Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
    Route::resource('homepage-sections', HomepageSectionController::class)->except('show')->parameters(['homepage-sections' => 'section']);
    Route::post('homepage-sections/{section}/move/{direction}', [HomepageSectionController::class, 'move'])->whereIn('direction', ['up', 'down'])->name('homepage-sections.move');
    Route::post('homepage-sections/{section}/toggle', [HomepageSectionController::class, 'toggle'])->name('homepage-sections.toggle');
    Route::get('homepage-sections/{section}/preview', [HomepageSectionController::class, 'preview'])->name('homepage-sections.preview');
    Route::resource('users', UserController::class)->except('show');
    Route::get('roles', [RoleController::class, 'index'])->name('roles.index');
    Route::post('categories/{category}/automatic-images', [CategoryController::class, 'uploadAutomaticImages'])->name('categories.automatic-images.store');
    Route::post('categories/{category}/automatic-images/remove-selected', [CategoryController::class, 'destroySelectedAutomaticImages'])->name('categories.automatic-images.remove-selected');
    Route::post('categories/{category}/automatic-images/{automaticImage}/remove', [CategoryController::class, 'destroyAutomaticImage'])->name('categories.automatic-images.destroy');
    Route::resource('categories', CategoryController::class)->except('show');
    Route::get('image-manager', [PostController::class, 'imageIndex'])->name('images.index');
    Route::post('image-manager/remove-selected', [PostController::class, 'removeSelectedPostImages'])->name('images.remove-selected');
    Route::post('image-manager/{post}/remove', [PostController::class, 'removePostImageFromManager'])->name('images.destroy');
    Route::get('media-trash', [MediaTrashController::class, 'index'])->name('media-trash.index');
    Route::get('media-trash/{mediaTrash}/preview', [MediaTrashController::class, 'preview'])->name('media-trash.preview');
    Route::get('media-trash/{mediaTrash}/download', [MediaTrashController::class, 'download'])->name('media-trash.download');
    Route::post('media-trash/{mediaTrash}/restore', [MediaTrashController::class, 'restore'])->name('media-trash.restore');
    Route::post('media-trash/{mediaTrash}/delete-permanently', [MediaTrashController::class, 'forceDelete'])->name('media-trash.force-delete');
    Route::resource('posts', PostController::class)->except('show');
    Route::resource('sections', HomepageSectionController::class)->except('show');
    Route::post('sections/{section}/move/{direction}', [HomepageSectionController::class, 'move'])->whereIn('direction',['up','down'])->name('sections.move');
    Route::get('sections/{section}/preview', [HomepageSectionController::class, 'preview'])->name('sections.preview');
    Route::resource('breaking', BreakingNewsController::class)->except('show')->parameters(['breaking'=>'breaking']);
    Route::resource('advertisements', AdvertisementController::class)->except('show');
    Route::resource('epapers', EPaperController::class)->except('show');
    // File uploads use POST transport; controllers still enforce the same update policies.
    Route::post('posts/{post}', [PostController::class, 'update']);
    Route::post('advertisements/{advertisement}', [AdvertisementController::class, 'update']);
    Route::post('epapers/{epaper}', [EPaperController::class, 'update']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
