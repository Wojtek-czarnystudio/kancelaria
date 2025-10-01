<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminSettingsController;
use App\Http\Controllers\UsersController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {

    // Route::get('/',[DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard',[DashboardController::class, 'index'])->name('dashboard');    

    // admin settings
    Route::get('/admin/settings',[AdminSettingsController::class, 'index'])->name('admin.settings.index');
    Route::get('/admin/settings/role',[AdminSettingsController::class, 'roleIndex'])->name('admin.settings.role.index');
    Route::post('/admin/settings/role', [AdminSettingsController::class, 'roleStore'])->name('admin.settings.role.store');
    Route::get('/admin/settings/role/edit/{id}', [AdminSettingsController::class, 'roleEdit'])->name('admin.settings.role.edit');
    Route::put('/admin/settings/role/update', [AdminSettingsController::class, 'roleUpdate'])->name('admin.settings.role.update');
    

    Route::get('/admin/settings/department',[AdminSettingsController::class, 'departmentIndex'])->name('admin.settings.department.index');
    Route::get('/admin/settings/department/create',[AdminSettingsController::class, 'departmentCreate'])->name('admin.settings.department.create');
    Route::get('/admin/settings/department/edit/{id}', [AdminSettingsController::class, 'departmentEdit'])->name('admin.settings.department.edit');
    Route::post('/admin/settings/department', [AdminSettingsController::class, 'departmentStore'])->name('admin.settings.department.store');
    Route::put('/admin/settings/department/update', [AdminSettingsController::class, 'departmentUpdate'])->name('admin.settings.department.update');

    Route::get('/admin/settings/sales',[AdminSettingsController::class, 'salesIndex'])->name('admin.settings.sales.index');
    Route::post('/admin/settings/sales',[AdminSettingsController::class, 'salesCreate'])->name('admin.settings.sales.store');
    Route::get('/admin/settings/sales/{level}/edit',[AdminSettingsController::class, 'salesEdit'])->name('admin.settings.sales.edit');
    Route::put('/admin/settings/sales/{level}',[AdminSettingsController::class, 'salesUpdate'])->name('admin.settings.sales.update');
    Route::delete('/admin/settings/sales/{level}',[AdminSettingsController::class, 'salesDestroy'])->name('admin.settings.sales.destroy');


    Route::get('/admin/users/', [UsersController::class, 'index'])->name('users');
    Route::get('/admin/users/create', [UsersController::class, 'create'])->name('users.create');
    Route::post('/admin/users', [UsersController::class, 'store'])->name('users.store');
    Route::get('/admin/users/edit/{id}', [UsersController::class, 'edit'])->name('users.edit');
    Route::put('/admin/users/update/{id}', [UsersController::class, 'update'])->name('users.update');
    Route::delete('/admin/users/{id}', [UsersController::class, 'destroy'])->name('users.destroy');

});

// Route::view('dashboard', 'dashboard')
//     ->middleware(['auth', 'verified'])
//     ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');

    Route::get('settings/two-factor', TwoFactor::class)
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});

require __DIR__.'/auth.php';
