<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DiceRollerController;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\TimeController;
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

Route::get('/', [CharacterController::class, 'index'])->name('mainpage');
Route::get('/worldbuilder', function () {
    return view('worldbuilder');
})->name('worldbuilder');
Route::post('/add-character', [CharacterController::class, 'addCharacter'])->name('addCharacter');
Route::post('/remove-character/{id}', [CharacterController::class, 'removeCharacter'])->name('removeCharacter');
Route::post('/reset-table', [CharacterController::class, 'resetTable'])->name('resetTable');
Route::post('/update-hp/{id}', [CharacterController::class, 'updateHP'])->name('updateHP');
Route::get('/time', [TimeController::class, 'get'])->name('time.get');
Route::post('/time', [TimeController::class, 'update'])->name('time.update');
Route::post('/roll', [DiceRollerController::class, 'roll'])->name("rollDice");