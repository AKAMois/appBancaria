<?php

use App\Http\Controllers\Admin\BizumController as AdminBizumController;
use App\Http\Controllers\Admin\ClientController as AdminClientController;
use App\Http\Controllers\Admin\CompteController as AdminCompteController;
use App\Http\Controllers\Admin\TipusCompteController as AdminTipusCompteController;
use App\Http\Controllers\Client\BizumController as ClientBizumController;
use App\Http\Controllers\Client\CompteController as ClientCompteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


//RUTA PÚBLICA
// Cualquiera puede acceder aquí, sin estar logueado
Route::get('/', function () {
    return view('welcome');
});


//DASHBOARD (redirige a admin o cliente según el rol)
// middleware(['auth', 'verified']) → solo acceden usuarios con sesión iniciada y email verificado
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


// RUTAS DE ADMINISTRADOR
// Todas las rutas de este grupo:
//   - Requieren estar logueado, verificado y ser admin (middleware isAdmin)
//   - Empiezan por /admin/... (prefix)
//   - Su nombre empieza por admin. (para usar route('admin.clients.index') etc.)
Route::middleware(['auth', 'verified', 'isAdmin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard del admin
        Route::get('/', [DashboardController::class, 'adminIndex'])->name('dashboard');

        // Route::resource() genera automáticamente las 7 rutas CRUD de un recurso.
        // except(['create', 'store']) → el admin no puede crear clientes ni cuentas manualmente,
        // así que eliminamos esas dos rutas. Se generan: index, show, edit, update, destroy.
        Route::resource('clients', AdminClientController::class)
            ->except(['create', 'store']);

        Route::resource('comptes', AdminCompteController::class)
            ->except(['create', 'store']);

        Route::resource('tipus-comptes', AdminTipusCompteController::class)
            ->except(['create', 'store']);

        // Los bizums no son un recurso completo, solo necesitamos listar y eliminar
        Route::get('bizums', [AdminBizumController::class, 'index'])->name('bizums.index');
        Route::delete('bizums/{bizum}', [AdminBizumController::class, 'destroy'])->name('bizums.destroy');
    });


// ── RUTAS DE CLIENTE ─────────────────────────────────────────────────────────
// Requieren estar logueado y verificado, pero no ser admin
Route::middleware(['auth', 'verified'])->group(function () {

    // Rutas del perfil (las gestiona Breeze, las mantenemos aquí)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // IMPORTANTE: /comptes/crear debe ir ANTES de /comptes/{compte}
    // Si no, Laravel interpretaría "crear" como un ID de cuenta y daría error 404
    Route::get('/comptes/crear', [ClientCompteController::class, 'create'])->name('comptes.create');
    Route::post('/comptes', [ClientCompteController::class, 'store'])->name('comptes.store');

    // Ver el detalle de una cuenta concreta
    // {compte} → Laravel busca automáticamente el Compte con ese ID (Route Model Binding)
    Route::get('/comptes/{compte}', [ClientCompteController::class, 'show'])->name('comptes.show');

    // Eliminar una cuenta propia
    Route::delete('/comptes/{compte}', [ClientCompteController::class, 'destroy'])->name('comptes.destroy');

    // Bizum: GET muestra el formulario, POST procesa la transferencia
    Route::get('/bizum', [ClientBizumController::class, 'index'])->name('bizum.index');
    Route::post('/bizum', [ClientBizumController::class, 'store'])->name('bizum.store');
});

// Rutas de autenticación generadas por Breeze (login, register, logout, etc.)
require __DIR__ . '/auth.php';
