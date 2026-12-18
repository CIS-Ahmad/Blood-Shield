
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BloodRequestController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BloodStorageController;

// ==========================================
// PUBLIC ROUTES
// ==========================================

Route::middleware('check.guest')->group(function () {

    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::post('/login/verify-main-admin', [AuthController::class, 'verifyMainAdmin'])
    ->name('login.verifyMainAdmin');

    Route::post('/login/cancel-main-admin', [AuthController::class, 'cancelMainAdminVerification'])
    ->name('login.cancelMainAdminVerification');

});
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');
// ==========================================
// PROTECTED ROUTES
// ==========================================

Route::middleware('check.login')->group(function () {

    
    // Home
    Route::get('/', [HomeController::class, 'index'])->name('home');

    // Donors
    Route::get('/donors', [DonorController::class, 'index'])
    ->name('donors.index');

    Route::get('/donors/create', [DonorController::class, 'create'])
        ->name('donors.create');

    // Email check must come before {id}
    Route::get('/donors/check-email', [DonorController::class, 'checkEmail'])
        ->name('donors.checkEmail');

    Route::get('/donors/{id}', [DonorController::class, 'show'])
        ->name('donors.show');

    Route::post('/donors', [DonorController::class, 'store'])
        ->name('donors.store');


    // Donations
    Route::get('/donations', [DonationController::class, 'index'])
        ->name('donations.index');

    Route::post('/donations/search', [DonationController::class, 'search'])
        ->name('donations.search');

    Route::post('/donations/record', [DonationController::class, 'store'])
        ->name('donations.store');

    Route::post('/storage/record-donation', [BloodStorageController::class, 'storeDonation'])
        ->name('storage.storeDonation');


    // Blood Storage
    Route::get('/storage', [BloodStorageController::class, 'index'])
        ->name('storage');

    Route::post('/storage/search-donor', [BloodStorageController::class, 'searchDonor'])
        ->name('storage.searchDonor');

    // About
    Route::get('/about', function () {
        return view('about');
        })->name('about');


     // Blood Requests
    Route::get('/blood-requests', [BloodRequestController::class, 'index'])
        ->name('blood-requests.index');
    
    Route::get('/blood-requests/create', [BloodRequestController::class, 'create'])
        ->name('blood-requests.create');

    Route::post('/blood-requests', [BloodRequestController::class, 'store'])
        ->name('blood-requests.store');

        Route::middleware('check.main.admin')->group(function () {

        Route::get('/admins', [AdminController::class, 'index'])
            ->name('admins.index');

        Route::get('/admins/create', [AdminController::class, 'create'])
            ->name('admins.create');

        Route::get('/admins/{id}', [AdminController::class, 'show'])
            ->name('admins.show');

        Route::post('/admins', [AdminController::class, 'store'])
            ->name('admins.store');

       

        Route::delete('/admins/{id}', [AdminController::class, 'destroy'])
            ->name('admins.destroy');
        
        Route::post('/admins/send-deletion-code', [AdminController::class, 'sendDeletionCode'])
            ->name('admins.sendDeletionCode');

        Route::post('/admins/verify-deletion', [AdminController::class, 'verifyDeletion'])
            ->name('admins.verifyDeletion.submit');

        Route::post('/admins/cancel-deletion', [AdminController::class, 'cancelDeletion'])
         ->name('admins.cancelDeletion');
    
    });

  

});
