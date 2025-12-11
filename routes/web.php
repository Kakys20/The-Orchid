<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ReservationServiceController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ClientPanelController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('rooms', RoomController::class);
    Route::resource('room-types', RoomTypeController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('reservations', ReservationController::class);
    Route::resource('services', ServiceController::class);
    
    Route::post(
        '/reservations/{reservation}/services',
        [ReservationServiceController::class, 'store']
    )->name('reservations.services.store');

    Route::delete(
        '/reservations/{reservation}/services/{service}',
        [ReservationServiceController::class, 'destroy']
    )->name('reservations.services.destroy');

    Route::get('/invoices', [InvoiceController::class, 'index'])
        ->name('invoices.index');

    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])
        ->name('invoices.show');

        Route::get('/reservations/{reservation}/invoice/create', [InvoiceController::class, 'createFromReservation'])
        ->name('reservations.invoice.create');

    Route::post('/reservations/{reservation}/invoice', [InvoiceController::class, 'storeFromReservation'])
        ->name('reservations.invoice.store');
    
    Route::post('/invoices/{invoice}/pay', [PaymentController::class, 'store'])
        ->name('invoices.pay');

    //panel cliente

    Route::get('/mi/reservas', [ClientPanelController::class, 'reservations'])
        ->name('client.reservations');

    Route::get('/mi/reservas/nueva', [ClientPanelController::class, 'createReservation'])
        ->name('client.reservations.create');

    Route::post('/mi/reservas', [ClientPanelController::class, 'storeReservation'])
        ->name('client.reservations.store');

    Route::get('/mi/facturas', [ClientPanelController::class, 'invoices'])
        ->name('client.invoices');

    
});

require __DIR__.'/auth.php';
