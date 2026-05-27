<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController; // Importar el controlador

// Registrar la ruta del recurso para el CRUD de productos
Route::apiResource('productos', ProductoController::class); 