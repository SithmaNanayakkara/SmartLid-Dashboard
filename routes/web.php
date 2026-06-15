<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\WorkerController;
use App\Http\Controllers\Admin\HelmetController;
use App\Http\Controllers\Admin\ImageController as AdminImageController;
use App\Http\Controllers\Admin\AlertController as AdminAlertController;
use App\Http\Controllers\Api\IngestController;
use App\Http\Controllers\FallDetectionController;
use App\Models\Fall;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Profile routes (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin dashboard
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

    // Workers CRUD
    Route::get('/workers', [WorkerController::class, 'index'])->name('workers.index');
    Route::get('/workers/create', [WorkerController::class, 'create'])->name('workers.create');
    Route::post('/workers', [WorkerController::class, 'store'])->name('workers.store');
    Route::get('/workers/{worker}', [WorkerController::class, 'show'])->name('workers.show');
    Route::get('/workers/{worker}/edit', [WorkerController::class, 'edit'])->name('workers.edit');
    Route::put('/workers/{worker}', [WorkerController::class, 'update'])->name('workers.update');
    Route::delete('/workers/{worker}', [WorkerController::class, 'destroy'])->name('workers.destroy');

    // Helmets CRUD
    Route::resource('helmets', HelmetController::class);

    // Images CRUD
    Route::resource('images', AdminImageController::class);

    // Alerts CRUD (if needed)
    Route::resource('alerts', AdminAlertController::class);

    // API ingestion endpoint (for helmet IoT data)
    Route::post('/api/ingest', [IngestController::class, 'store'])->name('api.ingest');


});



Route::prefix('admin')->group(function () {
    Route::resource('helmets', HelmetController::class);
    Route::get('helmets-deleted', [HelmetController::class, 'deleted'])->name('helmets.deleted');
    Route::post('helmets/{id}/restore', [HelmetController::class, 'restore'])->name('helmets.restore');
    Route::delete('helmets/{id}/force-delete', [HelmetController::class, 'forceDelete'])->name('helmets.forceDelete');
});





require __DIR__.'/auth.php';



Route::get('/', function () {
    return view('welcome');
});

Route::get('/falls-dashboard', function () {
    return view('dashboard'); // Blade file to create
})->name('falls.dashboard');

Route::get('/views.admin-workers.test', function () {
    return view('admin.workers.test');
})->name('helmet.simulation');

use App\Http\Controllers\SensorDataController;

Route::get('/alarm', [SensorDataController::class, 'index'])->name('alarm');