<?php

use App\Http\Controllers\PlaceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PlaceReviewController;
use App\Http\Controllers\PlaceLikeController;
use App\Http\Controllers\AdminPlaceController;
use App\Models\Place;
use Illuminate\Support\Facades\Route;

// Halaman utama: tampilkan welcome dengan data peta
Route::get('/', function () {
    $places     = Place::where('status', 'approved')->withCount(['reviews', 'likes'])->withAvg('reviews', 'rating')->latest()->get();
    $categories = Place::where('status', 'approved')->distinct()->pluck('category');

    return view('welcome', compact('places', 'categories'));
})->name('home');

// Alias /approved-places → halaman places.index (tabel daftar)
Route::get('/approved-places', [PlaceController::class, 'showApprovedPlaces'])
    ->name('places.index');

Route::get('/dashboard', function () {
    $user = request()->user();
    $isAdmin = $user->role === 'admin';

    $places = $isAdmin
        ? collect()
        : Place::where('user_id', $user->id)->latest()->get();
    $pendingCount = $isAdmin
        ? Place::where('status', 'pending')->count()
        : $places->where('status', 'pending')->count();

    return view('dashboard', compact('isAdmin', 'places', 'pendingCount'));
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::post('/places/{place}/like', [PlaceLikeController::class, 'toggle'])->name('places.like.toggle');
    Route::get('/places/{place}/reviews/create', [PlaceReviewController::class, 'create'])->name('places.reviews.create');
    Route::post('/places/{place}/reviews', [PlaceReviewController::class, 'store'])->name('places.reviews.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/places/suggest', [PlaceController::class, 'createSuggestion'])
        ->name('places.create');
    Route::post('/places/suggest', [PlaceController::class, 'storeSuggestion'])
        ->name('places.store');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.places.')->group(function () {
    Route::get('/places', [AdminPlaceController::class, 'index'])->name('index');
    Route::get('/places/create', [AdminPlaceController::class, 'create'])->name('create');
    Route::post('/places', [AdminPlaceController::class, 'store'])->name('store');
    Route::get('/places/{place}/edit', [AdminPlaceController::class, 'edit'])->name('edit');
    Route::put('/places/{place}', [AdminPlaceController::class, 'update'])->name('update');
    Route::delete('/places/{place}', [AdminPlaceController::class, 'destroy'])->name('destroy');
    Route::get('/places/pending', [PlaceController::class, 'adminIndex'])->name('pending');
    Route::patch('/places/{place}/approve', [PlaceController::class, 'approve'])->name('approve');
    Route::patch('/places/{place}/reject', [PlaceController::class, 'reject'])->name('reject');
});

require __DIR__.'/auth.php';
