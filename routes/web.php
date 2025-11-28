<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('dashboard', App\Livewire\ExamGenerator::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::get('settings', App\Livewire\Settings::class)
    ->middleware(['auth', 'role:admin'])
    ->name('settings');

    Route::get('library', App\Livewire\Library::class)->name('library');
    Route::get('library/{exam}', App\Livewire\LibraryDetail::class)->name('library.detail');
    Route::get('users', App\Livewire\Users::class)->middleware('role:admin')->name('users');
    Route::get('statistics', App\Livewire\Statistics::class)->middleware('role:admin')->name('statistics');

    Route::get('lang/{locale}', function ($locale) {
        if (in_array($locale, ['en', 'id'])) {
            session(['locale' => $locale]);
        }
        return back();
    })->name('lang.switch');

require __DIR__.'/auth.php';
