<?php

use App\Http\Controllers\AdminUpload\AchievementController;
use App\Http\Controllers\AdminUpload\OrganizationDetailController;
use App\Http\Controllers\AdminUpload\TeamController;
use App\Http\Controllers\UploaderAuthController;
use App\Models\AboutSection;
use App\Models\Team;
use App\Models\OrganizationDetail;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Collector\CollectorAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Collector\CollectorDashboardController;
use App\Http\Controllers\Collector\DonationController;
use App\Http\Controllers\Admin\CollectorController;
use App\Http\Controllers\SmsController;
use \App\Http\Controllers\AdminUpload\CarouselController;
use App\Http\Controllers\AdminUpload\AboutUsController;


Route::get('/', function () {
    $abouts = AboutSection::all();
    $teams = Team::all(); // Add this line
    $org = OrganizationDetail::first();
    return view('welcome', compact('abouts', 'teams', 'org'));
});


Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');         // Clear application cache
    Artisan::call('route:clear');         // Clear route cache
    Artisan::call('config:clear');        // Clear config cache
    Artisan::call('view:clear');          // Clear compiled views
    Artisan::call('event:clear');         // Clear cached events
    Artisan::call('optimize:clear');      // Clear all optimizations (includes config, route, view, etc.)

    return 'All caches cleared successfully!';
});
// Admin Auth Routes
Route::get('admin/register', [AdminAuthController::class, 'register'])->name('admin.register');
Route::post('admin/register', [AdminAuthController::class, 'handleRegister'])->name('admin.handleRegister');
Route::get('admin/login', [AdminAuthController::class, 'login'])->name('admin.login');
Route::post('admin/login', [AdminAuthController::class, 'handleLogin'])->name('admin.handleLogin');

// Collector Auth Routes
Route::get('collector/register', [CollectorAuthController::class, 'register'])->name('collector.register');
Route::post('collector/register', [CollectorAuthController::class, 'handleRegister'])->name('collector.handleRegister');
Route::get('collector/login', [CollectorAuthController::class, 'login'])->name('collector.login');
Route::post('collector/login', [CollectorAuthController::class, 'handleLogin'])->name('collector.handleLogin');


Route::post('/logout', function () {
    Auth::guard('admin')->logout();
    Auth::guard('collector')->logout();
    return redirect(to: '/');
})->name('logout');

// Admin Routes
Route::middleware(['auth:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('admin/donations', [AdminAuthController::class, 'index'])->name('admin.donations.index');
    Route::get('admin/users', [App\Http\Controllers\UserController::class, 'index'])->name('admin.users');
    Route::get('admin/users/create', [App\Http\Controllers\UserController::class, 'create'])->name('admin.users.create');
    Route::post('admin/users/store', [App\Http\Controllers\UserController::class, 'store'])->name('admin.users.store');
    Route::get('admin/users/edit/{id}', [App\Http\Controllers\UserController::class, 'edit'])->name('admin.users.edit');
    Route::post('admin/users/update/{id}', [App\Http\Controllers\UserController::class, 'update'])->name('admin.users.update');
    Route::delete('admin/users/{id}', [App\Http\Controllers\UserController::class, 'destroy'])->name('admin.users.delete');
    Route::get('/admin/users/{id}/activate', [App\Http\Controllers\UserController::class, 'activate'])->name('admin.users.activate');
    Route::get('/admin/users/{id}/deactivate', [App\Http\Controllers\UserController::class, 'deactivate'])->name('admin.users.deactivate');
    Route::delete('admin/donations/{id}', [AdminAuthController::class, 'destroy'])->name('admin.donations.destroy');

    Route::get('admin/collectors', [CollectorController::class, 'index'])->name('admin.collectors.index');
    Route::get('admin/collectors/create', [CollectorController::class, 'create'])->name('admin.collectors.create');
    Route::post('admin/collectors/store', [CollectorController::class, 'store'])->name('admin.collectors.store');
    Route::get('admin/collectors/edit/{id}', [CollectorController::class, 'edit'])->name('admin.collectors.edit');
    Route::post('admin/collectors/update/{id}', [CollectorController::class, 'update'])->name('admin.collectors.update');
    Route::post('admin/collectors/delete/{id}', [CollectorController::class, 'destroy'])->name('admin.collectors.delete');
    Route::get('/donation-form', [AdminAuthController::class, 'adminpayment'])->name('admin.donation.form');
    Route::post('/donation-store', [AdminAuthController::class, 'store'])->name('admin.storeDonation');
    Route::get('/admin/get-users/{place}', [AdminAuthController::class, 'getUsers']);
    Route::get('/admin/get-user-details/{id}', [AdminAuthController::class, 'getUserDetails']);
    Route::get('/admin/donations/today', [AdminAuthController::class, 'today'])->name('admin.donations.today');
    Route::get('/admin/donations/export/pdf', [AdminAuthController::class, 'exportPDF'])->name('admin.donations.export.pdf');
    Route::get('/admin/donations/export/today/pdf', [AdminAuthController::class, 'exportTodayPDF'])->name('admin.donations.export.today.pdf');
    // routes/web.php

    Route::get('/admin/donations/user-download/{user}', [AdminAuthController::class, 'downloadUserDonations'])->name('admin.donations.user.download');


});

// Collector Routes
Route::middleware(['auth:collector'])->group(function () {
    Route::get('/collector/dashboard', [CollectorDashboardController::class, 'index'])->name('collector.dashboard');
    Route::get('collector/donation-form', [DonationController::class, 'index'])->name('collector.donationForm');
    Route::post('collector/store-donation', [DonationController::class, 'store'])->name('collector.storeDonation');
    Route::get('collector/get-users/{place}', [DonationController::class, 'getUsers'])->name('collector.getUsers');
    Route::get('collector/get-user-details/{user_id}', [DonationController::class, 'getUserDetails'])->name('collector.getUserDetails');
    Route::get('collector/donations', [CollectorAuthController::class, 'index'])->name('collector.donations.index');
});
// routes/uploader admin //
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('carousels', CarouselController::class);
    Route::get('carousels/create', [CarouselController::class, 'create'])->name('carousels.create');
    Route::post('carousels', [CarouselController::class, 'store'])->name('carousels.store');
    Route::get('carousels/{id}/edit', [CarouselController::class, 'edit'])->name('carousels.edit');
    Route::delete('carousels/{id}', [CarouselController::class, 'destroy'])->name('carousels.destroy');
    Route::get('/about/create', [AboutUsController::class, 'create'])->name('about.create');
    Route::post('/about/store', [AboutUsController::class, 'store'])->name('about.store');
    Route::delete('/about/{id}', [AboutUsController::class, 'destroy'])->name('about.destroy');
    Route::get('/about/{id}/edit', [AboutUsController::class, 'edit'])->name('about.edit');
    Route::put('/about/{id}/update', [AboutUsController::class, 'update'])->name('about.update');
    Route::get('/teams/create', [TeamController::class, 'create'])->name('teams.create');
    Route::post('/teams/store', [TeamController::class, 'store'])->name('teams.store');
    Route::get('teams/{id}/edit', [TeamController::class, 'edit'])->name('teams.edit');
    Route::put('teams/{id}/update', [TeamController::class, 'update'])->name('teams.update');
    Route::delete('teams/{id}', [TeamController::class, 'destroy'])->name('teams.destroy');
    Route::get('/achievements/create', [AchievementController::class, 'create'])->name('achievements.create');
    Route::post('/achievements/store', [AchievementController::class, 'store'])->name('achievements.store');
    Route::get('/achievements/{id}/edit', [AchievementController::class, 'edit'])->name('achievements.edit');
    Route::put('/achievements/{id}', [AchievementController::class, 'update'])->name('achievements.update');
    Route::delete('/achievements/{id}', [AchievementController::class, 'destroy'])->name('achievements.destroy');
    Route::get('/organization/create', [OrganizationDetailController::class, 'create'])->name('organization.create');
    Route::post('/organization/store', [OrganizationDetailController::class, 'store'])->name('organization.store');
    Route::get('/organization/{id}/edit', [OrganizationDetailController::class, 'edit'])->name('organization.edit');
    Route::put('/organization/{id}', [OrganizationDetailController::class, 'update'])->name('organization.update');
    Route::delete('/organization/{id}', [OrganizationDetailController::class, 'destroy'])->name('organization.destroy');

});

Route::get('/home', function () {
    return view('adminfronted.home');
})->name('frontend.home');
Route::get('/about', [AboutUsController::class, 'index'])->name('frontend.about');
Route::get('/teams', [TeamController::class, 'index'])->name('frontend.teams');
Route::get('/achievements', [AchievementController::class, 'index'])->name('admin.achievements.index');

Route::get('/contact', [OrganizationDetailController::class, 'show'])->name('organization.frontend.show');
Route::get('/adminnav', function () {
    return view('adminlayouts.adminnavbar');
});

Route::prefix('uploader')->name('uploader.')->group(function () {
    Route::get('/login', [UploaderAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [UploaderAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [UploaderAuthController::class, 'logout'])->name('logout');

    Route::middleware('auth:uploader')->group(function () {
        Route::get('/dashboard', function () {
            return view('adminlayouts.adminnavbar');
        })->name('dashboard');

        // Add uploader-specific routes here
    });
});

Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'hi'])) {
        Session::put('locale', $locale);
    }
    return redirect()->back();
})->name('lang.switch');

Route::get('/test-lang', function () {
    return view('langtest');
});



