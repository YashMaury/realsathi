<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Support\SupportController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});
Route::middleware(['auth', 'verified', 'paid'])->group(function () {
    Route::get('dashboard', fn() => view('dashboard'))->name('dashboard');
    Route::resource('admin/users', \App\Http\Controllers\Admin\UserController::class);
    Route::resource('tools/user-status', \App\Http\Controllers\Tools\UserStatusController::class);
    Route::resource('tools/user-role', \App\Http\Controllers\Tools\UserRoleController::class);
    Route::resource('tools/wallet-manager', \App\Http\Controllers\Tools\WalletManagerController::class);
    Route::resource('services', App\Http\Controllers\Services\Forms\ServiceController::class);
    Route::resource('wallet', App\Http\Controllers\Wallet\WalletController::class);
    Route::resource('passbook', App\Http\Controllers\Passbook\PassbookController::class);
    Route::resource('support', App\Http\Controllers\Support\SupportController::class);
    Route::resource('reports', App\Http\Controllers\Services\Lists\ServiceListController::class);
    Route::resource('admin/services-list', App\Http\Controllers\Admin\ServicesListController::class);
    Route::resource('admin/service-pricing', App\Http\Controllers\Admin\ServicePricingController::class);
    Route::resource('admin/user-pricing', App\Http\Controllers\Admin\UserPricingController::class);
    Route::resource('admin/roles', App\Http\Controllers\Admin\RolesController::class);
    Route::resource('admin/permissions', App\Http\Controllers\Admin\PermissionsController::class);
    Route::resource('announcements', App\Http\Controllers\Admin\AnnouncementsController::class);
    
    Route::resource('auth/transaction-pin', App\Http\Controllers\Profile\TransactionPinController::class);
    
    // AJAX routes for real-time chat
    Route::post('/support/tickets/{ticket}/message', [SupportController::class, 'sendMessage'])->name('support.ticket.message');
    Route::post('/support/tickets/{ticket}/action', [SupportController::class, 'action'])->name('support.ticket.action');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
require __DIR__.'/services.php';
require __DIR__.'/services-list.php';
require __DIR__.'/receipts.php';
