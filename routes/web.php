<?php

use App\Http\Controllers\RoleManagementController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Auth::routes();

Route::get('/', function() {
    return redirect()->route('login');
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::group(['prefix' => 'user-management/', 'middleware' => 'auth'], function() {
    # User Management Routes
    Route::get('users', [UserManagementController::class, 'index'])->name('user-management.index');
    Route::post('user/store', [UserManagementController::class, 'store'])->name('user-management.store');
    Route::put('update/user', [UserManagementController::class, 'update'])->name('user-management.update');
    Route::delete('delete/user', [UserManagementController::class, 'delete'])->name('user-management.delete');
    #Roles Management Routes
    Route::get('Roles', [RoleManagementController::class, 'index'])->name('role-management.index');
    Route::post('Role/store', [RoleManagementController::class, 'store'])->name('role-management.store');
    Route::put('update/role', [RoleManagementController::class, 'update'])->name('role-management.update');
    Route::delete('delete/role', [RoleManagementController::class, 'delete'])->name('role-management.delete');
});