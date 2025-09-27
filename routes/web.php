<?php

use App\Http\Controllers\Admin\BuildingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CheckRole;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\OwnerController;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Owner\BillCategoryController;
use App\Http\Controllers\Owner\FlatController;
use App\Http\Controllers\Owner\BillController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


// Landing page
Route::get('/', function () {
    return view('welcome');
});

// Dashboard (redirect based on role)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ================== ADMIN ROUTES ==================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    // Route::resource('owners', OwnerController::class)->except(['index','show', 'edit', 'update']);
    Route::get('owners', [OwnerController::class, 'index'])->name('admin.owners.index');
    Route::get('owners/create', [OwnerController::class, 'create'])->name('admin.owners.create');
    Route::post('owners', [OwnerController::class, 'store'])->name('admin.owners.store');
    Route::delete('owners/{tenant}', [OwnerController::class, 'destroy'])->name('admin.owners.destroy');

    Route::get('/owners/{owner}/edit', [OwnerController::class, 'edit'])->name('admin.owners.edit');
    Route::put('/owners/{owner}', [OwnerController::class, 'update'])->name('admin.owners.update');


    Route::get('tenants',            [TenantController::class, 'index'])->name('admin.tenants.index');
    Route::get('tenants/create',     [TenantController::class, 'create'])->name('admin.tenants.create');
    Route::post('tenants',           [TenantController::class, 'store'])->name('admin.tenants.store');
    Route::delete('tenants/{tenant}', [TenantController::class, 'destroy'])->name('admin.tenants.destroy');

    Route::get('/tenants/{tenant}/edit', [TenantController::class, 'edit'])->name('admin.tenants.edit');
    Route::put('/tenants/{tenant}', [TenantController::class, 'update'])->name('admin.tenants.update');


    Route::get('buildings',            [BuildingController::class, 'index'])->name('admin.buildings.index');
    Route::get('buildings/create',     [BuildingController::class, 'create'])->name('admin.buildings.create');
    Route::post('buildings',           [BuildingController::class, 'store'])->name('admin.buildings.store');
    Route::delete('buildings/{building}', [BuildingController::class, 'destroy'])->name('admin.buildings.destroy');

    Route::get('/buildings/{building}/edit', [BuildingController::class, 'edit'])->name('admin.buildings.edit');
    Route::put('/buildings/{building}', [BuildingController::class, 'update'])->name('admin.buildings.update');

    // Route::resource('buildings', \App\Http\Controllers\Admin\BuildingController::class);

    // Route::resource('tenants', TenantController::class)->except(['show', 'edit', 'update']);
});

// ================== OWNER ROUTES ==================
Route::middleware(['auth', 'role:owner'])->prefix('owner')->group(function () {
    // Route::resource('flats', FlatController::class)->except(['show']);
    Route::get('flats',            [FlatController::class, 'index'])->name('owner.flats.index');
    Route::get('flats/create',     [FlatController::class, 'create'])->name('owner.flats.create');
    Route::post('flats',           [FlatController::class, 'store'])->name('owner.flats.store');
    Route::get('/flats/{flat}/edit', [FlatController::class, 'edit'])->name('owner.flats.edit');
    Route::put('/flats/{flat}', [FlatController::class, 'update'])->name('owner.flats.update');
    Route::delete('/flats/{flat}', [FlatController::class, 'destroy'])->name('owner.flats.destroy');


    Route::get('bills',            [BillController::class, 'index'])->name('owner.bills.index');
    Route::get('bills/create',     [BillController::class, 'create'])->name('owner.bills.create');
    Route::post('bills',           [BillController::class, 'store'])->name('owner.bills.store');

    Route::get('/owner/bills/{bill}/edit', [BillController::class, 'edit'])->name('owner.bills.edit');
    Route::put('/owner/bills/{bill}', [BillController::class, 'update'])->name('owner.bills.update');
    Route::delete('/owner/bills/{bill}', [BillController::class, 'destroy'])->name('owner.bills.destroy');

    // Custom route to mark bill as paid
    Route::post('bills/{bill}/pay', [BillController::class, 'pay'])->name('bills.pay');

    Route::get('bill-categories',            [BillCategoryController::class, 'index'])->name('owner.bill-categories.index');
    Route::get('bill-categories/create',     [BillCategoryController::class, 'create'])->name('owner.bill-categories.create');
    Route::post('bill-categories',           [BillCategoryController::class, 'store'])->name('owner.bill-categories.store');
    Route::delete('/bill-categories/{billCategory}', [BillCategoryController::class, 'destroy'])->name('owner.bill-categories.destroy');
    Route::get('/bill-categories/{billCategory}/edit', [BillCategoryController::class, 'edit'])->name('owner.bill-categories.edit');
    Route::put('/bill-categories/{billCategory}', [BillCategoryController::class, 'update'])->name('owner.bill-categories.update');
});

// ================== TENANT ROUTES ==================
Route::middleware(['auth', 'role:tenant'])->prefix('tenant')->group(function () {
    Route::get('dashboard', function () {
        return view('tenant.dashboard');
    })->name('tenant.dashboard');
});

require __DIR__ . '/auth.php';


// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });


// // Route::middleware(['auth', 'verified'])->group(function () {
// //     Route::middleware(['role:admin'])->group(function () {
// //         Route::resource('owners', OwnerController::class);
// //         Route::resource('tenants', TenantController::class);
// //     });

// //     Route::middleware(['role:owner'])->group(function () {
// //         Route::resource('flats', FlatController::class);
// //         Route::resource('bills', BillController::class);
// //     });
// // });

// require __DIR__.'/auth.php';
