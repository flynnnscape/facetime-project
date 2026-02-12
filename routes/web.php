<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Laravel\Fortify\Features;

use App\Http\Controllers\UserController;
use App\Models\Attendance;
use Carbon\Carbon;
use App\Models\User;
use App\Http\Controllers\Settings\ProfileController;



/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard Redirect (ROLE-BASED ENTRY)
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', function () {
            /** @var User $user */
        $user = Auth::user();

        if ($user->hasRole(['super_admin', 'admin'])) {
            return redirect()->route('dashboard.admin');
        }

        if ($user->hasRole('manager')) {
            return redirect()->route('dashboard.manager');
        }

        if ($user->hasRole('station')) {
            return redirect()->route('dashboard.station');
        }

        return redirect()->route('dashboard.user');
    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Dashboards
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:super_admin|admin')->group(function () {
        Route::get('/dashboard/admin', fn () =>
            Inertia::render('Dashboard/Admin')
        )->name('dashboard.admin');
    });

    Route::middleware('role:manager')->group(function () {
        Route::get('/dashboard/manager', fn () =>
            Inertia::render('Dashboard/Manager')
        )->name('dashboard.manager');
    });

    Route::middleware('role:station')->group(function () {
        Route::get('/dashboard/station', fn () =>
            Inertia::render('Dashboard/Station')
        )->name('dashboard.station');
    });

    Route::middleware('role:employee')->group(function () {
        Route::get('/dashboard/user', fn () =>
            Inertia::render('Dashboard/User')
        )->name('dashboard.user');
    });
});

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::patch('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::patch('/users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');

    Route::middleware(['auth'])->group(function () {
    Route::get('/settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/settings/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Avatar upload (POST is best for files)
    Route::post('/settings/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');

    Route::delete('/settings/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Settings
|--------------------------------------------------------------------------
*/

require __DIR__ . '/settings.php';
