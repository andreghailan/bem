<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KementerianController;
use App\Http\Controllers\DepartemenController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\SprintController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\AdminAspirasiController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\ProkerController;
use App\Http\Controllers\BemSettingController;
use App\Http\Controllers\NilaiUtamaController;
use App\Http\Controllers\AdminProkerController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\AdminArtikelController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\InstagramPostController;
use App\Http\Controllers\KalenderController;
use App\Http\Controllers\LpjReportController;

/*
|--------------------------------------------------------------------------
| Public Portal Routes (no auth required)
|--------------------------------------------------------------------------
*/
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/berita', [ArtikelController::class, 'berita'])->name('berita.index');
Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel.index');
Route::get('/artikel/{slug}', [ArtikelController::class, 'show'])->name('artikel.show');
Route::get('/program-kerja', [ProkerController::class, 'index'])->name('proker.index');
Route::get('/program-kerja/{slug}', [ProkerController::class, 'show'])->name('proker.show');

Route::prefix('lentera')->name('portal.')->group(function () {
    Route::get('/', [PortalController::class, 'index'])->name('index');
    Route::get('/laporan/buat', [PortalController::class, 'create'])->name('create');
    Route::post('/laporan', [PortalController::class, 'store'])->name('store');
    Route::get('/laporan/{aspirasi}', [PortalController::class, 'show'])->name('show');
    Route::post('/laporan/{aspirasi}/like', [PortalController::class, 'like'])->name('like');
    Route::post('/laporan/{aspirasi}/reply', [PortalController::class, 'reply'])->name('reply');
    Route::post('/reply/{reply}/like', [PortalController::class, 'likeReply'])->name('reply.like');
});

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/auth/google/redirect', [AuthController::class, 'redirectToGoogle'])->name('auth.google.redirect');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/register/verify-otp', [AuthController::class, 'showVerifyOtp'])->name('register.otp.form');
    Route::post('/register/verify-otp', [AuthController::class, 'verifyOtp'])->name('register.otp.verify');
    Route::post('/register/resend-otp', [AuthController::class, 'resendOtp'])->name('register.otp.resend');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Portal Auth Routes (public users)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profil', [PortalController::class, 'profile'])->name('portal.profile');
    Route::put('/profil', [PortalController::class, 'profileUpdate'])->name('portal.profile.update');
});

/*
|--------------------------------------------------------------------------
| Dashboard Routes (internal staff)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:super_admin,admin,kementerian,departemen'])
    ->prefix('dashboard')
    ->name('dashboard.')
    ->group(function () {

        // Main dashboard (role-based)
        Route::get('/', [DashboardController::class, 'index'])->name('index');

        // Kementerian ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
        Route::resource('kementerian', KementerianController::class);

        // Departemen ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
        Route::resource('departemen', DepartemenController::class)->parameters(['departemen' => 'departemen']);

        // Users ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
        Route::resource('users', UserController::class);

        // Projects ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
        Route::resource('projects', ProjectController::class);

        // Sprints (nested under project) ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
        Route::prefix('projects/{project}')->name('projects.')->group(function () {
            Route::post('sprints', [SprintController::class, 'store'])->name('sprints.store');
            Route::patch('sprints/{sprint}', [SprintController::class, 'update'])->name('sprints.update');
            Route::delete('sprints/{sprint}', [SprintController::class, 'destroy'])->name('sprints.destroy');
        });

        // Tasks ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
        Route::post('tasks', [TaskController::class, 'store'])->name('tasks.store');
        Route::get('tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
        Route::put('tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
        Route::delete('tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
        Route::patch('tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');
        Route::post('tasks/{task}/comment', [TaskController::class, 'comment'])->name('tasks.comment');

        // LPJ ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
        Route::resource('lpj', LpjReportController::class)
            ->only(['index', 'create', 'store', 'show', 'destroy']);
        Route::get('lpj/{lpj}/download', [LpjReportController::class, 'download'])->name('lpj.download');
        Route::patch('lpj/{lpj}/status', [LpjReportController::class, 'updateStatus'])
            ->middleware('role:super_admin,admin')
            ->name('lpj.updateStatus');

        // Admin: Aspirasi Management ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
        Route::middleware('role:super_admin,admin')
            ->prefix('aspirasi')
            ->name('aspirasi.')
            ->group(function () {
                Route::get('/', [AdminAspirasiController::class, 'index'])->name('index');
                Route::get('/export', [AdminAspirasiController::class, 'export'])->name('export');
                Route::get('/{aspirasi}', [AdminAspirasiController::class, 'show'])->name('show');
                Route::post('/{aspirasi}/reply', [AdminAspirasiController::class, 'reply'])->name('reply');
                Route::patch('/{aspirasi}/status', [AdminAspirasiController::class, 'updateStatus'])->name('updateStatus');
            });

        // Admin: BEM Public Website Content ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
        Route::middleware('role:super_admin,admin')->group(function () {
            Route::resource('bem-settings', BemSettingController::class)->only(['index', 'store', 'edit', 'update']);
            Route::resource('nilai-utama', NilaiUtamaController::class)->except(['show']);
            Route::resource('program-kerja', AdminProkerController::class)->except(['show']);
            Route::resource('anggota', AnggotaController::class)
                ->parameters(['anggota' => 'anggota'])
                ->except(['show']);
            Route::resource('layanan', LayananController::class)->except(['show']);

            Route::resource('artikel-admin', AdminArtikelController::class)
                ->parameters(['artikel-admin' => 'artikel_admin'])
                ->names('artikel-admin')
                ->except(['show']);

            Route::resource('galeri', GaleriController::class)->except(['show']);
            Route::resource('instagram-posts', InstagramPostController::class)->except(['show']);
            Route::post('instagram-posts/fetch-oembed', [InstagramPostController::class, 'fetchOembed'])->name('instagram.fetch');
            Route::post('instagram-posts/fetch-og', [InstagramPostController::class, 'fetchOpenGraph'])->name('instagram.fetch-og');
            Route::get('instagram-posts/check-credentials', [InstagramPostController::class, 'checkCredentials'])->name('instagram.check-credentials');
            Route::resource('kalender', KalenderController::class)->except(['show']);
        });
    });
