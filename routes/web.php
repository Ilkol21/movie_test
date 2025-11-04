<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\Client;
use App\Http\Controllers\Admin;


Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ]
], function() {

    Route::get('/', [Client\HomeController::class, 'index'])->name('home');
    Route::get('/movies/{movie}', [Client\MovieController::class, 'show'])->name('movie.show');

    Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {

        Route::get('/', function () {
            return redirect()->route('admin.movies.index');
        })->name('dashboard');

        Route::resource('movies', Admin\MovieController::class);
        Route::resource('persons', Admin\PersonController::class);
        Route::resource('tags', Admin\TagController::class)->except(['edit', 'update', 'show']);
    });

});


Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
