<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\KategoriSuratController;

Route::get('/', function () {
    return redirect()->route('surat.index');
});

// Surat
Route::resource('surat', SuratController::class);
Route::delete('/surat/{id}', [SuratController::class, 'destroy'])->name('surat.destroy');
Route::get('surat/{surat}/download', [SuratController::class, 'download'])->name('surat.download');

// Kategori
Route::resource('kategori', KategoriSuratController::class)->parameters(['kategori' => 'kategori']);
Route::delete('/kategori/{id}', [KategoriSuratController::class, 'destroy'])->name('kategori.destroy');


// About
Route::view('about', 'about')->name('about');
