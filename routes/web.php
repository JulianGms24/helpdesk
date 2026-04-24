<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/admin', function () {
    return "Panel de administrador";
})->middleware(['auth', 'role:admin']);

Route::get('/tecnico',function(){
    return "Panel de tecnico";
}) ->middleware(['auth','role:tecnico']);

Route::get('/usuario',function(){
    return "Panel de Usuario";
})->middleware(['auth','role:usuario']);

Route::resource('tickets', TicketController::class)->middleware('auth'); 
Route::put('/tickets/{ticket}/estado', [TicketController::class, 'cambiarEstado'])
    ->name('tickets.estado')
    ->middleware('auth');

Route::put('/tickets/{ticket}/asignar', [TicketController::class, 'asignarTecnico'])
    ->name('tickets.asignar')
    ->middleware(['auth','role:admin']);