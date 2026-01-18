<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\BloodRequestController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {

    Route::middleware(['role:donor'])->group(function () {
        Route::get('/donor/dashboard', [DonorController::class,'dashboard'])->name('donor.dashboard');
        Route::get('/donor/profile', [DonorController::class,'profile'])->name('donor.profile');
        Route::post('/donor/profile', [DonorController::class,'updateProfile'])->name('donor.profile.update');
    });

    Route::middleware(['role:hospital'])->group(function () {
        Route::get('/hospital/dashboard', [HospitalController::class,'dashboard'])->name('hospital.dashboard');
        Route::get('/hospital/request', [BloodRequestController::class,'create'])->name('blood.request.create');
        Route::post('/hospital/request', [BloodRequestController::class,'store'])->name('blood.request.store');
        Route::get('/hospital/my-requests', [HospitalController::class,'myRequests'])->name('hospital.my.requests');
    });

    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/dashboard', [AdminController::class,'dashboard'])->name('admin.dashboard');
        Route::get('/admin/requests', [AdminController::class,'requests'])->name('admin.requests');
        Route::get('/admin/donors', [AdminController::class,'donors'])->name('admin.donors');
        Route::get('/admin/request/{id}', [AdminController::class,'requestDetail'])->name('admin.request.detail');
        Route::post('/admin/request/{id}/respond', [AdminController::class,'respondToRequest'])->name('admin.request.respond');
    });

});

require __DIR__.'/auth.php';
