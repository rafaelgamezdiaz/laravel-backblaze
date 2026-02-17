<?php

use App\Http\Controllers\BackBlazeController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');



Route::get('/prueba-backblaze', [BackBlazeController::class, 'show'])->name('backblaze.show');
Route::post('/prueba-backblaze/upload', [BackBlazeController::class, 'uploadFile'])
    ->name('backblaze.upload');



require __DIR__.'/settings.php';
