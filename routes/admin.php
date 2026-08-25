<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AmenityController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\RoomCategoryController;
use App\Http\Controllers\Admin\RoomController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Panel Routes
|--------------------------------------------------------------------------
| All routes here are prefixed with /admin and named admin.*
| 'auth'  -> must be logged in
| 'admin' -> must be a user_type = admin, active account
| Individual routes/groups below add 'permission:xxx' as needed.
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('permission:bookings.view')->group(function () {
        Route::get('bookings/calendar', [BookingController::class, 'calendar'])->name('bookings.calendar');
        Route::get('bookings', [BookingController::class, 'index'])->name('bookings.index');

        Route::middleware('permission:bookings.create')->group(function () {
            Route::get('bookings/create', [BookingController::class, 'create'])->name('bookings.create');
            Route::post('bookings', [BookingController::class, 'store'])->name('bookings.store');
        });

        Route::get('bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');

        Route::middleware('permission:bookings.edit')->group(function () {
            Route::post('bookings/{booking}/check-in', [BookingController::class, 'checkIn'])->name('bookings.check-in');
            Route::post('bookings/{booking}/check-out', [BookingController::class, 'checkOut'])->name('bookings.check-out');
        });
    });

    // Role management (create dynamic roles, assign permissions via checkboxes)
    Route::middleware('permission:roles.manage')->group(function () {
        Route::get('roles/datatable', [RoleController::class, 'datatable'])->name('roles.datatable');
        Route::resource('roles', RoleController::class)->except(['show']);
        Route::get('roles/{role}/permissions', [RoleController::class, 'editPermissions'])->name('roles.permissions.edit');
        Route::put('roles/{role}/permissions', [RoleController::class, 'updatePermissions'])->name('roles.permissions.update');
    });

    // Admin/employee user management (create employee, assign role)
    Route::middleware('permission:users.manage')->group(function () {
        Route::get('users/datatable', [AdminUserController::class, 'datatable'])->name('users.datatable');
        Route::resource('users', AdminUserController::class)->except(['show']);
    });

    /*
    |----------------------------------------------------------------------
    | Phase 4 — Hotel Core Setup
    |----------------------------------------------------------------------
    | Room categories, rooms (with photos + amenities), and the amenity
    | catalog used to tag rooms.
    */

    // Room categories (e.g. Deluxe, Suite, Standard)
    Route::middleware('permission:room_categories.view')->group(function () {
        Route::get('room-categories/datatable', [RoomCategoryController::class, 'datatable'])->name('room-categories.datatable');
        Route::get('room-categories', [RoomCategoryController::class, 'index'])->name('room-categories.index');

        Route::middleware('permission:room_categories.create')->group(function () {
            Route::get('room-categories/create', [RoomCategoryController::class, 'create'])->name('room-categories.create');
            Route::post('room-categories', [RoomCategoryController::class, 'store'])->name('room-categories.store');
        });

        Route::middleware('permission:room_categories.edit')->group(function () {
            Route::get('room-categories/{roomCategory}/edit', [RoomCategoryController::class, 'edit'])->name('room-categories.edit');
            Route::put('room-categories/{roomCategory}', [RoomCategoryController::class, 'update'])->name('room-categories.update');
        });

        Route::middleware('permission:room_categories.delete')->group(function () {
            Route::delete('room-categories/{roomCategory}', [RoomCategoryController::class, 'destroy'])->name('room-categories.destroy');
        });
    });

    // Rooms (with photos + amenities)
    Route::middleware('permission:rooms.view')->group(function () {
        Route::get('rooms/datatable', [RoomController::class, 'datatable'])->name('rooms.datatable');
        Route::get('rooms', [RoomController::class, 'index'])->name('rooms.index');

        Route::middleware('permission:rooms.create')->group(function () {
            Route::get('rooms/create', [RoomController::class, 'create'])->name('rooms.create');
            Route::post('rooms', [RoomController::class, 'store'])->name('rooms.store');
        });

        Route::middleware('permission:rooms.edit')->group(function () {
            Route::get('rooms/{room}/edit', [RoomController::class, 'edit'])->name('rooms.edit');
            Route::put('rooms/{room}', [RoomController::class, 'update'])->name('rooms.update');
            Route::delete('room-images/{roomImage}', [RoomController::class, 'destroyImage'])->name('room-images.destroy');
            Route::put('room-images/{roomImage}/primary', [RoomController::class, 'setPrimaryImage'])->name('room-images.primary');
        });

        Route::middleware('permission:rooms.delete')->group(function () {
            Route::delete('rooms/{room}', [RoomController::class, 'destroy'])->name('rooms.destroy');
        });
    });

    // Amenity catalog (tags attached to rooms) — reuses the rooms.* permissions
    Route::middleware('permission:rooms.view')->group(function () {
        Route::get('amenities', [AmenityController::class, 'index'])->name('amenities.index');

        Route::middleware('permission:rooms.create')->group(function () {
            Route::post('amenities', [AmenityController::class, 'store'])->name('amenities.store');
        });

        Route::middleware('permission:rooms.edit')->group(function () {
            Route::put('amenities/{amenity}', [AmenityController::class, 'update'])->name('amenities.update');
        });

        Route::middleware('permission:rooms.delete')->group(function () {
            Route::delete('amenities/{amenity}', [AmenityController::class, 'destroy'])->name('amenities.destroy');
        });
    });
});
