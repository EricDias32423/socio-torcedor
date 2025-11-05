<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoticiaController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/inicio', function () {
    return view('PaginaInicial');
})-> name('inicio'); 



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


Route::get('/noticias', function () {
    return view('noticias.index');
})->name('noticias.index');

Route::get('/formulario', [NoticiaController::class, 'formulario']);

Route::get('/formulario_deletar/{id}', [NoticiaController::class, 'formulario_deletar']);

Route::get('/formulario_visualizar/{id}', [NoticiaController::class, 'visualiza_formulario']);

Route::get('/formulario_alterar/{id}', [NoticiaController::class, 'formulario_alterar']); 

Route::post('/salva_formulario',[NoticiaController::class,'salva_formulario'])->name('salva_formulario');

Route::post('/muda_formulario',[NoticiaController::class,'muda_formulario'])->name('alterar_formulario');

Route::post('/deleta_formulario',[NoticiaController::class,'deleta'])->name('apaga_formulario');
    
Route::get('/tabela', [NoticiaController::class, 'tabela']);

Route::post('/tabela',[NoticiaController::class,'mostra_noticia_filtro'])->name('mostra_notica_filtro');
