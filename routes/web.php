<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

require __DIR__.'/auth.php';

// Home route
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/pdf', function () {
    $title = 'Dogada Kedar';
    $date = now();
    return view('pdf.purposal', compact('title', 'date'));
});

Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'np'])) { // Validate supported languages
        Session::put('locale', $locale);
    }

    return redirect()->back();

})->name('lang.switch');

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
