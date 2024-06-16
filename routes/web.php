<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\TimeController;
use App\Http\Controllers\DiceRollerController;
use App\Http\Controllers\RandomNamesController;
use App\Http\Controllers\RandomCityController;
use App\Http\Controllers\CoordsManager;
use App\Http\Controllers\SortableController;
use App\Http\Controllers\CampaignController;


Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/', [CharacterController::class, 'index'])->name('mainpage');
    Route::get('/professions', function () {
        return view('professions');
    })->name('professions');
    Route::get('/mysessionlist', function(){
        return view ('mysessionlist');
    })->name('mysessionlist');
    Route::get('/createnewcampaign', function(){
        return view ('newcampaignform');
    })->name('createnewcampaign');

    Route::get('/campaign/{id}/characters', [CharacterController::class, 'getCharacters']);
    Route::post('/campaign/{id}/add-character', [CharacterController::class, 'addCharacter'])->name('addCharacter');
    Route::delete('/campaign/{id}/remove-character/{characterId}', [CharacterController::class, 'removeCharacter'])->name('removeCharacter');
    Route::delete('/campaign/{id}/reset-table', [CharacterController::class, 'resetTable'])->name('resetTable');
    Route::patch('/campaign/{id}/update-hp/{characterId}', [CharacterController::class, 'updateHP'])->name('updateHP');
    
    Route::delete('/user/campaigns/{id}', [CampaignController::class, 'delete'])->name('campaigns.delete');
    Route::delete('/user/campaigns/leave/{id}', [CampaignController::class, 'leaveCampaign'])->name('campaigns.leave');
    Route::get('/campaign/{id}', [CampaignController::class, 'sessionLoader'])->name('campaign.show');
    Route::get('/campaigns', [CampaignController::class, 'index'])->name('campaigns.index');
    Route::post('/invitations/respond/{id}', [CampaignController::class, 'respondInvitation'])->name('invitations.respond');
    Route::post('/invitations/send', [CampaignController::class, 'sendInvitation'])->name('invitations.send');
    Route::get('/invitations/check', [CampaignController::class, 'checkInvitations'])->name('invitations.check');
    Route::get('/campaigns', [CampaignController::class, 'show'])->name('campaigns.show');
    Route::post('/add-campaign', [CampaignController::class, 'create'])->name('addCampaign');
    //Route::get('/time', [TimeController::class, 'get'])->name('time.get');
    Route::post('/time/{id}', [TimeController::class, 'update'])->name('time.update');
    Route::post('/roll', [DiceRollerController::class, 'roll'])->name('rollDice');
    Route::post('/generate-name', [RandomNamesController::class, 'generate'])->name('generate-name');
    Route::post('/generate-city', [RandomCityController::class, 'generate'])->name('generate-city');
    Route::patch('/coords/{id}', [CoordsManager::class, 'update'])->name('update-coords');
    Route::get('/coords/{id}', [CoordsManager::class, 'get'])->name('get-coords');
    //Route::get('/get-sortable-data', [SortableController::class, 'get']);
    //Route::any('/save-sortable-data', [SortableController::class, 'store']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
