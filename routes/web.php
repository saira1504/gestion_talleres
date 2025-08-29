<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TallerController;
use App\Http\Controllers\InscripcionController;

// Rutas públicas
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Ruta de prueba simple
Route::get('/home-test', function () {
    return '<h1>¡Página de bienvenida funcionando!</h1><p>La vista welcome está cargando correctamente.</p>';
});

// Ruta de prueba con vista simplificada
Route::get('/welcome-simple', function () {
    return view('welcome-simple');
});

// Ruta de prueba
Route::get('/test', function () {
    return 'Página de prueba funcionando correctamente';
});

// Ruta de prueba de la vista welcome
Route::get('/test-welcome', function () {
    return view('welcome');
});

// Rutas de autenticación
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas protegidas
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/perfil', [DashboardController::class, 'perfil'])->name('perfil');
    Route::put('/perfil', [DashboardController::class, 'actualizarPerfil'])->name('perfil.actualizar');

    // Talleres
    Route::get('/talleres', [TallerController::class, 'index'])->name('talleres.index');
    Route::get('/talleres/{taller}', [TallerController::class, 'show'])->name('talleres.show');

    // Inscripciones
    Route::get('/mis-inscripciones', [InscripcionController::class, 'index'])->name('inscripciones.index');
    Route::post('/talleres/{taller}/inscribir', [InscripcionController::class, 'store'])->name('inscripciones.store');
    Route::delete('/inscripciones/{inscripcion}/cancelar', [InscripcionController::class, 'cancelar'])->name('inscripciones.cancelar');
    Route::post('/inscripciones/{inscripcion}/calificar', [InscripcionController::class, 'calificar'])->name('inscripciones.calificar');
    Route::get('/inscripciones/{inscripcion}', [InscripcionController::class, 'show'])->name('inscripciones.show');
});

// Rutas de administración (solo para administradores)
// Route::middleware(['auth', 'admin'])->group(function () {
//     Route::resource('admin/talleres', TallerController::class)->except(['index', 'show']);
//     Route::get('/admin/talleres', [TallerController::class, 'index'])->name('admin.talleres.index');
// });
