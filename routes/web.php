<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\TimeController;
use App\Http\Controllers\DiceRollerController;
use App\Http\Controllers\RandomNamesController;
use App\Http\Controllers\RandomCityController;
use App\Http\Controllers\CoordsManager;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ImageUploadController;
use App\Http\Controllers\CharacterSheetTableController;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::middleware(['auth:sanctum','DecryptCampaignId','IsCampaignMember'])->group(function(){
    //CHARACTER-SHEET
    Route::get('/charactersheet/{campaignId}/{characterSheetId}',[CharacterSheetTableController::class,'getCharacterSheetPage']);
    Route::get('/images/{campaignId}', [ImageUploadController::class, 'getImagesByCampaignId']);
    Route::get('/roundcounter/{campaignId}/get', [CharacterController::class, 'getRoundCounter']);

    //CHARACTER SHEET TABLE CRUD
    Route::get('/charactersheettable/{campaignId}/getCharacterSheet', [CharacterSheetTableController::class, 'getCharacterSheet']);
    Route::post('/charactersheettable/{campaignId}/createCharacterSheet',[CharacterSheetTableController::class, 'createCharacterSheet']);
    Route::post('/charactersheettable/{campaignId}/updateCharacterSheet',[CharacterSheetTableController::class, 'updateCharacterSheet']);
    Route::delete('/charactersheettable/{campaignId}/deleteCharacterSheet',[CharacterSheetTableController::class, 'deleteCharacterSheet']);
    Route::get('/charactersheettable/{campaignId}/loadCharacterSheets',[CharacterSheetTableController::class, 'loadCharacterSheets']);
    Route::get('/charactersheettable/{campaignId}',[CharacterSheetTableController::class, 'viewCharacterSheetTable']);

    //ROLL
    Route::post('/{campaignId}/roll', [DiceRollerController::class, 'roll']);
    Route::get('/{campaignId}/getRollLog',[DiceRollerController::class, 'getRollLog']);
});
Route::middleware(['auth:sanctum','DecryptCampaignId'])->group(function () {

    //MENU
    Route::get('/', function(){
        return redirect()->route('mysessionlist');
    }
    )->name('mainpage');
    Route::get('/professions/{campaignId}', function () {
        return view('professions');
    })->name('professions');
    Route::get('/mysessionlist', function(){
        return view ('mysessionlist');
    })->name('mysessionlist');
    Route::get('/createnewcampaign', function(){
        return view ('newcampaignform');
    })->name('createnewcampaign');
    Route::get('/searchbar/{campaignId}',function(){
        return view('searcher');
    });
    
    //CAMPAIGN CONTROLS
    Route::get('/campaign/{campaignId}/characters', [CharacterController::class, 'getCharacters']);
    Route::delete('/user/campaign/{campaignId}', [CampaignController::class, 'delete']);
    Route::delete('/user/campaign/leave/{campaignId}', [CampaignController::class, 'leaveCampaign']);
    Route::get('/campaign/{campaignId}', [CampaignController::class, 'sessionLoader']);
    Route::get('/campaign/{campaignId}/checkOwnership/{userId}', [CampaignController::class, 'checkOwnership']);
    Route::get("/{campaignId}/isOwner", [Authcontroller::class, "isOwner"]);
    Route::get("/{campaignId}/isMod", [Authcontroller::class, "isMod"]);

    //PAWN COORDS GETTER
    Route::get('/coords/{campaignId}', [CoordsManager::class, 'get']);

    //TIME
    Route::get('/time/{campaignId}/get', [TimeController::class, 'getTime']);

    //ONLINE LIST
    Route::get('/campaign/{campaignId}/members', [CampaignController::class, 'getMembers']);
    Route::post('/campaign/{campaignId}/track', [CampaignController::class, 'trackUser']);
    

    //INVITATION SYSTEM
    Route::post('/invitations/respond/{invitationid}', [CampaignController::class, 'respondInvitation']);
    Route::post('/invitations/send', [CampaignController::class, 'sendInvitation']);
    Route::get('/invitations/check', [CampaignController::class, 'checkInvitations']);


    //SEARCHER API
    Route::get('/sindex', [SearchController::class, 'index']);
    Route::get('/search', [SearchController::class, 'search']);
    Route::get('/details', [SearchController::class, 'details']);

    //AUTH CHECK
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/campaigns/show', [CampaignController::class, 'show']);
    Route::post('/campaign/create', [CampaignController::class, 'create']);

});

//ROUTES THAT REQUIRES PERMISSIONS
Route::middleware(['auth:sanctum' , 'DecryptCampaignId' ,'IsOwnerOrMod'])->group(function () {

    Route::get('/charactersheet/{campaignId}/getCharacterSheetsAsDM',[CharacterSheetTableController::class,'getCharacterSheetsAsDM']);

    //UPLOAD IMAGE CONTROLLERS
    Route::get('/imageuploader/{campaignId}',[ImageUploadController::class,'uploadform']);
    Route::get('/image/{campaignId}/gridBg', [ImageUploadController::class, 'getGridBg']);
    Route::post('/image/{campaignId}/uploadImage',[ImageUploadController::class,'uploadImage'])->name('store.image');
    route::post('/image/{campaignId}/changeGridBackground',[ImageUploadController::class,'changeGridBackground']);
    route::post('/image/{campaignId}/deleteImage',[ImageUploadController::class,'deleteImage']);
    route::post('/image/{campaignId}/renameImage',[ImageUploadController::class,'renameImage']);


    //UPDATE TIME
    Route::post('/time/{campaignId}/update', [TimeController::class, 'update']);

    //GRID OPTIONS (ADD, REMOVE, RESET TABLE AND UPDATE HP/COORDS)
    Route::post('/campaign/{campaignId}/add-character', [CharacterController::class, 'addCharacter']);
    Route::delete('/campaign/{campaignId}/remove-character/{characterId}', [CharacterController::class, 'removeCharacter']);
    Route::delete('/campaign/{campaignId}/reset-table', [CharacterController::class, 'resetTable']);
    Route::patch('/campaign/{campaignId}/update-hp/{characterId}', [CharacterController::class, 'updateHP']);
    Route::patch('/coords/{campaignId}/update-coords/{pawnId}', [CoordsManager::class, 'update']);

    //ROUND MANAGER
    Route::patch('/roundcounter/{campaignId}/update', [CharacterController::class, 'updateRoundCounter']);

    //GPT CALLS
    Route::post('/generate-name/{campaignId}', [RandomNamesController::class, 'generate']);
    Route::post('/generate-city/{campaignId}', [RandomCityController::class, 'generate']);

    //PROMOTE/DEMOTE CAMPAIGN MEMBERS
    Route::post('/campaign/{campaignId}/promote/{userId}', [CampaignController::class, 'promoteMember']);
    Route::post('/campaign/{campaignId}/demote/{userId}', [CampaignController::class, 'demoteMember']);

    //EVENTS
    Route::get('/campaign/{campaignId}/pickEvent', [EventController::class, 'getRandomEvent']);
    Route::post('/campaign/{campaignId}/insertEvent',[EventController::class, 'insertEvent']);
    Route::patch('/campaign/{campaignId}/updateEvent',[EventController::class, 'updateEvent']);
    Route::delete('/campaign/{campaignId}/deleteEvent',[EventController::class, 'deleteEvent']);
    Route::get('/campaign/{campaignId}/getEventTable',[EventController::class, 'getEventTable']);

    Route::get('/events/{campaignId}',function(){
        return view('eventtable');
    });
});