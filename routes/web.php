<?php

use App\Livewire\Admin\Users\Index as UsersIndex;
use App\Livewire\Ams\Assets\Index as AssetsIndex;
use App\Livewire\Ams\Dashboard;
use App\Livewire\Ams\Inventory\Index as InventoryIndex;
use App\Livewire\Ams\Suppliers\Index as SuppliersIndex;
use App\Livewire\Ams\Tickets\Index as TicketsIndex;
use App\Livewire\Ams\WorkOrders\Index as WorkOrdersIndex;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Auth\VerifyEmailCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
    Route::get('/forgot-password', ForgotPassword::class)->name('password.request');
    Route::get('/reset-password/{token}', ResetPassword::class)->name('password.reset');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/verify-email', VerifyEmailCode::class)->name('verification.notice');

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');
});

Route::middleware(['auth', 'verified'])->group(function (): void {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/ams/assets', AssetsIndex::class)->middleware('permission:assets.view')->name('ams.assets');
    Route::get('/ams/tickets', TicketsIndex::class)->middleware('role_or_permission:super-admin|tickets.view|tickets.create')->name('ams.tickets');
    Route::get('/ams/work-orders', WorkOrdersIndex::class)->middleware('permission:work-orders.view')->name('ams.work-orders');
    Route::get('/ams/inventory', InventoryIndex::class)->middleware('permission:inventory.view')->name('ams.inventory');
    Route::get('/ams/suppliers', SuppliersIndex::class)->middleware('permission:suppliers.manage')->name('ams.suppliers');
    Route::get('/admin/users', UsersIndex::class)->middleware('permission:users.manage')->name('admin.users');
});
