<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DiceRollerController;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\TimeController;
use App\Http\Controllers\NameGeneratorController;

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
//Route::get('/generate-name', [NameGeneratorController::class, 'generate']);
Route::post('/generate-name', [NameGeneratorController::class, 'generate'])->name('generate-name');


