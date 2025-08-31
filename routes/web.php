<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Livewire\Usuario\Usuarios;
use App\Livewire\Usuario\EditUsuario;

use App\Livewire\Cadimp\Cadimps;
use App\Livewire\Cadimp\Cadimpp;
use App\Livewire\Cadimp\CadimpView;
use App\Livewire\Cadimp\CadimpCreate;
use App\Livewire\Cadimp\CadimpEdit;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Painel Inicial
Route::view('/', 'welcome')->name('welcome');


Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';

// Cadimp
Route::get('/cadimp/cadimps',Cadimps::class)->name('cadimp.cadimps')->middleware('auth');
Route::get('/cadimp/cadimpcreate',CadimpCreate::class)->name('cadimp.create')->middleware('auth');
Route::get('/cadimp/cadimpedit/{id?}', CadimpEdit::class)->name('cadimp.edit')->middleware('auth');

//Usuário
Route::get('/usuario/usuarios',Usuarios::class)->name('usuario.usuarios')->middleware('auth');
Route::get('/usuario/edit/{id?}', EditUsuario::class)->name('usuario.edicao')->middleware('auth');

// disponibilizada para consulta publica
Route::get('/cadimp/cadimpp',Cadimpp::class)->name('cadimp.cadimpp')->middleware('guest');
Route::get('/cadimp/cadimpview/{id?}', CadimpView::class)->name('cadimp.view')->middleware('guest');


