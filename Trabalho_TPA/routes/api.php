<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ProjetoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\RepositorioController;
use App\Http\Controllers\ArquivoController;

Route::apiResource('usuarios', UsuarioController::class);

Route::apiResource('projetos', ProjetoController::class);

Route::apiResource('categorias', CategoriaController::class);

Route::apiResource('repositorios', RepositorioController::class);

Route::apiResource('arquivos', ArquivoController::class);