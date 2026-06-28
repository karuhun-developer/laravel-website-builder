<?php

use App\Http\Controllers\PageMediaController;
use App\Http\Controllers\PagePreviewController;
use App\Livewire\PageBuilder;
use App\Livewire\PageList;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('pages.index'));

// Page Builder Routes
Route::prefix('builder')->name('builder.')->group(function () {
    Route::get('/pages', PageList::class)->name('index');
    Route::get('/create', PageBuilder::class)->name('create');
    Route::get('/edit/{pageId}', PageBuilder::class)->name('edit');
});

// Named alias for the page list
Route::get('/pages', PageList::class)->name('pages.index');

// Public page preview
Route::get('/preview/{page:slug}', [PagePreviewController::class, 'show'])->name('page.preview');

// API Routes for media
Route::prefix('api/page-builder')->name('api.page-builder.')->group(function () {
    Route::post('/media', [PageMediaController::class, 'upload'])->name('media.upload');
    Route::get('/media', [PageMediaController::class, 'index'])->name('media.index');
    Route::delete('/media/{media}', [PageMediaController::class, 'destroy'])->name('media.destroy');
});
