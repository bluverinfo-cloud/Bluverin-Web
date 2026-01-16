<?php

use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;
use Modules\BusinessSettingsModule\Entities\BusinessSettings;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('lang/{locale}', [LandingController::class, 'lang'])->name('lang');
// Redirect requests for /public/assets/... to /assets/... (compat for templates using asset('public/...'))
Route::get('public/assets/{path}', function ($path) {
    return redirect('/assets/' . $path);
})->where('path', '.*');

// Serve files requested under /public/* from the real public directory (local dev workaround)
Route::get('public/{path}', function ($path) {
    $full = public_path($path);
    if (file_exists($full) && is_file($full)) {
        return response()->file($full);
    }
    abort(404);
})->where('path', '.*');

// Serve requests that point to storage/app/public/... (local-only compatibility)
Route::get('storage/app/public/{path}', function ($path) {
    $full = storage_path('app/public/' . $path);
    if (file_exists($full) && is_file($full)) {
        return response()->file($full);
    }
    abort(404);
})->where('path', '.*');

// Temporarily redirect root to admin login while landing page settings are missing locally
Route::get('/', function () {
    return redirect('admin/auth/login');
})->name('home');
Route::get('page/about-us', [LandingController::class, 'aboutUs'])->name('page.about-us');
Route::get('page/privacy-policy', [LandingController::class, 'privacyPolicy'])->name('page.privacy-policy');
Route::get('page/terms-and-conditions', [LandingController::class, 'termsAndConditions'])->name('page.terms-and-conditions');
Route::get('page/contact-us', [LandingController::class, 'contactUs'])->name('page.contact-us');
Route::get('page/cancellation-policy', [LandingController::class, 'cancellationPolicy'])->name('page.cancellation-policy');
Route::get('page/refund-policy', [LandingController::class, 'refundPolicy'])->name('page.refund-policy');
Route::get('maintenance-mode', [LandingController::class, 'maintenanceMode'])->name('maintenance-mode');

Route::fallback(function () {
    return redirect('admin/auth/login');
});

Route::get('test', function (){

});



