<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Simple route without middleware
// tells Inertia to render the Vue page called Welcome (resources/js/pages/Welcome.vue)
// and gives this route a name.
Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');


Route::get('dashboard', function () {
    $user = auth()->user();
    $taskStats = [
        'completed' => $user->tasks()->where('completed', true)->count(),
        'todo' => $user->tasks()->where('completed', false)->count(),
    ];

    return Inertia::render('Dashboard', ['taskStats' => $taskStats]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('stopwatch', function () {
    return Inertia::render('Stopwatch');
})->middleware(['auth', 'verified'])->name('stopwatch');

// group => same middleware to multiple routes
Route::middleware(['auth', 'verified'])->group(function () {
    // resource => Instead of manually defining every CRUD route, Laravel can generate them automatically. (7 of them)
    // only => if app only needs some of the routes
    Route::resource('tasks', TaskController::class)->only(['index', 'store', 'update', 'destroy']);
    // bulk custom actions had names...instead of 5 DELETE tasks, you will have 1 bulk action
    Route::post('tasks/bulk-delete', [TaskController::class, 'bulkDelete'])->name('tasks.bulk-delete');
    Route::post('tasks/bulk-complete', [TaskController::class, 'bulkComplete'])->name('tasks.bulk-complete');
});

// Splits routes into separate files.
require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
