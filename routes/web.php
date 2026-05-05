<?php

use App\Http\Controllers\AdminUnit\ComplaintController as AdminUnitComplaintController;
use App\Http\Controllers\AdminUnit\DashboardController as AdminUnitDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Manajemen\DashboardController as ManajemenDashboardController;
use App\Http\Controllers\MasterData\ComplaintCategoryController as MasterComplaintCategoryController;
use App\Http\Controllers\Pelapor\ComplaintController as PelaporComplaintController;
use App\Http\Controllers\Pelapor\DashboardController as PelaporDashboardController;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        /** @var \App\Models\User $user */
        $user = auth()->user()->loadMissing('role');

        return redirect()->route($user->dashboardRouteName());
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'active.user', 'role:pelapor'])->prefix('pelapor')->name('pelapor.')->group(function () {
    Route::get('/dashboard', PelaporDashboardController::class)->name('dashboard');
    Route::resource('complaints', PelaporComplaintController::class)->only(['index', 'create', 'store', 'show']);
});

Route::middleware(['auth', 'active.user', 'role:admin_unit,super_admin'])->prefix('admin-unit')->name('admin-unit.')->group(function () {
    Route::get('/dashboard', AdminUnitDashboardController::class)->name('dashboard');
    Route::get('/complaints', [AdminUnitComplaintController::class, 'index'])->name('complaints.index');
    Route::get('/complaints/{complaint}', [AdminUnitComplaintController::class, 'show'])->name('complaints.show');
    Route::patch('/complaints/{complaint}/status', [AdminUnitComplaintController::class, 'updateStatus'])->name('complaints.update-status');
    Route::post('/complaints/{complaint}/responses', [AdminUnitComplaintController::class, 'storeResponse'])->name('complaints.responses.store');
    Route::post('/complaints/{complaint}/escalate', [AdminUnitComplaintController::class, 'escalate'])->name('complaints.escalate');
});

Route::middleware(['auth', 'active.user', 'role:manajemen,super_admin'])->prefix('manajemen')->name('manajemen.')->group(function () {
    Route::get('/dashboard', ManajemenDashboardController::class)->name('dashboard');
});

Route::middleware(['auth', 'active.user', 'role:manajemen,super_admin'])->prefix('master')->name('master.')->group(function () {
    Route::get('/complaint-categories', [MasterComplaintCategoryController::class, 'index'])->name('complaint-categories.index');
    Route::get('/complaint-categories/{complaintCategory}/edit', [MasterComplaintCategoryController::class, 'edit'])->name('complaint-categories.edit');
    Route::patch('/complaint-categories/{complaintCategory}', [MasterComplaintCategoryController::class, 'update'])->name('complaint-categories.update');
});

Route::middleware(['auth', 'active.user', 'role:super_admin'])->prefix('super-admin')->name('super-admin.')->group(function () {
    Route::get('/dashboard', SuperAdminDashboardController::class)->name('dashboard');
});
