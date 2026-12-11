<?php

use App\Http\Controllers\Admin\AuditoriaController;
use App\Http\Controllers\Admin\BloqueoAdminController;
use App\Http\Controllers\Admin\DespachoController as AdminDespachoController;
use App\Http\Controllers\Admin\SeccionController as AdminSeccionController;
use App\Http\Controllers\Admin\SesionAdminController;
use App\Http\Controllers\Admin\UsuarioController as AdminUsuarioController;
use App\Http\Controllers\Api\Internal\PuntoColaboracionController;
use App\Http\Controllers\AsistenteController;
use App\Http\Controllers\AutenticacionController;
use App\Http\Controllers\BloqueoController;
use App\Http\Controllers\BusquedaController;
use App\Http\Controllers\GeneracionWordController;
use App\Http\Controllers\PuntoController;
use App\Http\Controllers\PuntoFilaController;
use App\Http\Controllers\PuntoRevisionController;
use App\Http\Controllers\SalaController;
use App\Http\Controllers\SesionController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AutenticacionController::class, 'iniciarSesion'])
    ->middleware('throttle:6,1')
    ->name('login');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AutenticacionController::class, 'cerrarSesion'])->name('logout');
    Route::get('/me', [AutenticacionController::class, 'usuarioActual'])->name('me');

    Route::get('/sesion-activa', [SesionController::class, 'activa'])->name('sesion-activa');
    Route::get('/sesiones/{sesion}', [SesionController::class, 'mostrar'])->name('sesiones.mostrar');

    Route::get('/sala', [SalaController::class, 'mostrar'])->name('sala.mostrar');
    Route::get('/sala/{sesion}', [SalaController::class, 'mostrarSesion'])->name('sala.mostrar-sesion');

    Route::get('/buscar', [BusquedaController::class, 'index'])->name('busqueda.index');

    // Experimental — disponible para cualquier usuario autenticado (la
    // lectura ya es transversal en toda la app, ver App\Support\Recuperador).
    Route::post('/asistente', [AsistenteController::class, 'preguntar'])->name('asistente.preguntar');

    Route::post('/puntos', [PuntoController::class, 'store'])->name('puntos.store');
    Route::patch('/puntos/reordenar', [PuntoController::class, 'reordenar'])->name('puntos.reordenar');
    Route::post('/puntos/imagenes', [PuntoController::class, 'subirImagen'])->name('puntos.imagenes');
    Route::put('/puntos/{punto}', [PuntoController::class, 'update'])->name('puntos.update');
    Route::delete('/puntos/{punto}', [PuntoController::class, 'destroy'])->name('puntos.destroy');
    Route::post('/puntos/{punto}/token-colaboracion', [PuntoController::class, 'tokenColaboracion'])->name('puntos.token-colaboracion');
    Route::get('/puntos/{punto}/revisiones', [PuntoRevisionController::class, 'index'])->name('puntos.revisiones');

    Route::post('/secciones/{seccion}/filas', [PuntoFilaController::class, 'store'])->name('filas.store');
    Route::patch('/secciones/{seccion}/filas/reordenar', [PuntoFilaController::class, 'reordenar'])->name('filas.reordenar');
    Route::post('/puntos/{punto}/filas', [PuntoFilaController::class, 'storeParaPunto'])->name('puntos.filas.store');
    Route::patch('/puntos/{punto}/filas/reordenar', [PuntoFilaController::class, 'reordenarParaPunto'])->name('puntos.filas.reordenar');
    Route::put('/filas/{fila}', [PuntoFilaController::class, 'update'])->name('filas.update');
    Route::delete('/filas/{fila}', [PuntoFilaController::class, 'destroy'])->name('filas.destroy');

    Route::post('/puntos/{punto}/bloqueo', [BloqueoController::class, 'tomar'])->name('puntos.bloqueo.tomar');
    Route::delete('/puntos/{punto}/bloqueo', [BloqueoController::class, 'liberar'])->name('puntos.bloqueo.liberar');

    Route::post('/sesiones/{sesion}/generar-word', [GeneracionWordController::class, 'generar'])->name('sesiones.generar-word');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::apiResource('secciones', AdminSeccionController::class)
            ->except('show')
            ->parameters(['secciones' => 'seccion']);

        Route::apiResource('despachos', AdminDespachoController::class)->only(['index', 'store', 'update']);
        Route::patch('/despachos/{despacho}/activo', [AdminDespachoController::class, 'alternarActivo'])->name('despachos.alternar-activo');

        Route::apiResource('usuarios', AdminUsuarioController::class)->only(['index', 'store', 'update']);
        Route::patch('/usuarios/{usuario}/activo', [AdminUsuarioController::class, 'alternarActivo'])->name('usuarios.alternar-activo');
        Route::patch('/usuarios/{usuario}/asistente', [AdminUsuarioController::class, 'alternarAsistente'])->name('usuarios.alternar-asistente');

        Route::get('/sesiones', [SesionAdminController::class, 'index'])->name('sesiones.index');
        Route::post('/sesiones/{sesion}/cerrar', [SesionAdminController::class, 'cerrar'])->name('sesiones.cerrar');
        Route::post('/sesiones/{sesion}/reabrir', [SesionAdminController::class, 'reabrir'])->name('sesiones.reabrir');

        Route::get('/bloqueos', [BloqueoAdminController::class, 'index'])->name('bloqueos.index');
        Route::delete('/bloqueos/{punto}', [BloqueoAdminController::class, 'liberar'])->name('bloqueos.liberar');

        Route::get('/auditoria', [AuditoriaController::class, 'index'])->name('auditoria.index');
    });
});

// Llamado solo por el servicio Node de Hocuspocus (onLoadDocument/
// onStoreDocument) — protegido por secreto compartido, no por Sanctum.
Route::middleware('interno')->prefix('internal')->name('internal.')->group(function () {
    Route::get('/puntos/{punto}', [PuntoColaboracionController::class, 'mostrarContenido'])->name('puntos.mostrar');
    Route::put('/puntos/{punto}/contenido', [PuntoColaboracionController::class, 'guardarContenido'])->name('puntos.guardar');
});
