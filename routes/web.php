<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ActivityUpdateController;

use App\Models\Activity;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    $today = now()->toDateString();

    $activities = Activity::with([
            'updates' => function ($query) use ($today) {
                $query->whereDate('created_at', $today)
                    ->with('user');
            },
            'creator'
        ])
        ->whereHas('updates', function ($query) use ($today) {
            $query->whereDate('created_at', $today);
        })
        ->latest()
        ->get();

    return view('dashboard', compact('activities'));

})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
    
    Route::get('/reports', [ReportController::class, 'index'])
    ->name('reports.index');
});

/*
|--------------------------------------------------------------------------
| Activity Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/activities', [ActivityController::class, 'index'])
        ->name('activities.index');

    Route::get('/activities/create', [ActivityController::class, 'create'])
        ->name('activities.create');

    Route::post('/activities', [ActivityController::class, 'store'])
        ->name('activities.store');

    Route::get('/activities/{id}', [ActivityController::class, 'show'])
        ->name('activities.show');

    Route::post('/activity-updates', [ActivityUpdateController::class, 'store'])
        ->name('updates.store');
});

require __DIR__.'/auth.php';