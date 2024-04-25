<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DiceRollerController;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\TimeController;
use App\Http\Controllers\RandomNamesController;
use App\Http\Controllers\RandomCityController;
use App\Http\Controllers\CoordsManager;
use App\Http\Controllers\SortableController;
use App\Models\SortableSession;

Route::get('/', [CharacterController::class, 'index'])->name('mainpage');
Route::get('/worldbuilder', function () {
    return view('worldbuilder');
})->name('worldbuilder');
Route::post('/add-character', [CharacterController::class, 'addCharacter'])->name('addCharacter');
Route::delete('/remove-character/{id}', [CharacterController::class, 'removeCharacter'])->name('removeCharacter');
Route::delete('/reset-table', [CharacterController::class, 'resetTable'])->name('resetTable');
Route::get('/charactersinit',[CharacterController::class, 'index'])->name('fetchinit');
Route::patch('/update-hp/{id}', [CharacterController::class, 'updateHP'])->name('updateHP');
Route::get('/time', [TimeController::class, 'get'])->name('time.get');
Route::post('/time', [TimeController::class, 'update'])->name('time.update');
Route::post('/roll', [DiceRollerController::class, 'roll'])->name("rollDice");
Route::post('/generate-name', [RandomNamesController::class, 'generate'])->name('generate-name');
Route::post('/generate-city', [RandomCityController::class, 'generate'])->name('generate-city');
Route::patch('/coords/{id}',[CoordsManager::class,'update'])->name('update-coords');

Route::get('/coords', [CoordsManager::class,'get'])->name('get-coords');
Route::get('/get-sortable-data',[SortableController::class,'get']);
Route::any('/save-sortable-data',[SortableController::class,'store']);


