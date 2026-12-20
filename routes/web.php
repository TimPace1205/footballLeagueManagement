<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\FixtureController;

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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/teams',[TeamController::class,'listTeams']) ->name('teams.index');
Route::get('/players',[PlayerController::class,'listPlayers']) ->name('players.index');
Route::get('/fixtures',[FixtureController::class,'listFixtures']) ->name('fixtures.index');

Route::post('/teams',[TeamController::class,'addTeam'])->name('teams.add');
Route::post('/players',[PlayerController::class,'addPlayer'])->name('players.add');
Route::post('/fixtures',[FixtureController::class,'addFixture'])->name('fixtures.add');

Route::get('/teams/{id}/edit', [TeamController::class, 'editTeam'])->name('teams.edit');

Route::put('/teams/{id}', [TeamController::class, 'updateTeam'])->name('teams.update');

Route::get('/players/{id}/edit', [PlayerController::class, 'editPlayer'])->name('players.edit');

Route::put('/players/{id}', [PlayerController::class, 'updatePlayer'])->name('players.update');

Route::get('/fixtures/{id}/edit', [FixtureController::class, 'editFixture'])->name('fixtures.edit');

Route::put('/fixtures/{id}', [FixtureController::class, 'updateFixture'])->name('fixtures.update');