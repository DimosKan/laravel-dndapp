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
use App\Http\Controllers\UserRolePermissionController;
use App\Http\Controllers\SearchController;


Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {

    //MENU
    Route::get('/', function(){
        return redirect()->route('mysessionlist');
    }
    )->name('mainpage');
    Route::get('/professions', function () {
        return view('professions');
    })->name('professions');
    Route::get('/mysessionlist', function(){
        return view ('mysessionlist');
    })->name('mysessionlist');
    Route::get('/createnewcampaign', function(){
        return view ('newcampaignform');
    })->name('createnewcampaign');
    Route::get('/searchbar',function(){
        return view('searcher');
    });

    //CAMPAIGN CONTROLS
    Route::get('/campaign/{campaignId}/characters', [CharacterController::class, 'getCharacters']);
    Route::delete('/user/campaign/{campaignId}', [CampaignController::class, 'delete']);
    Route::delete('/user/campaign/leave/{campaignId}', [CampaignController::class, 'leaveCampaign']);
    Route::get('/campaign/{campaignId}', [CampaignController::class, 'sessionLoader']);
    Route::get('/campaigns/show', [CampaignController::class, 'show']);
    Route::post('/campaign/create', [CampaignController::class, 'create']);

    //INVITATION SYSTEM
    Route::post('/invitations/respond/{invitationid}', [CampaignController::class, 'respondInvitation']);
    Route::post('/invitations/send', [CampaignController::class, 'sendInvitation']);
    Route::get('/invitations/check', [CampaignController::class, 'checkInvitations']);

    //TIME
    Route::get('/time/{campaignId}/get', [TimeController::class, 'getTime']);

    //ROLL
    Route::post('/roll', [DiceRollerController::class, 'roll']);

    //PAWN COORDS GETTER
    Route::get('/coords/{campaignId}', [CoordsManager::class, 'get']);

    //ONLINE LIST
    Route::get('/campaign/{campaignId}/members', [CampaignController::class, 'getMembers']);
    Route::post('/campaign/{campaignId}/track', [CampaignController::class, 'trackUser']);

    //SEARCHER API
    Route::get('/sindex', [SearchController::class, 'index']);
    Route::get('/search', [SearchController::class, 'search']);
    Route::get('/details', [SearchController::class, 'details']);

    //AUTH CHECK
    Route::get('/campaign/{campaignId}/checkOwnership/{userId}', [CampaignController::class, 'checkOwnership']);
    Route::get("/{campaignId}/isOwner", [Authcontroller::class, "isOwner"]);
    Route::get("/{campaignId}/isMod", [Authcontroller::class, "isMod"]);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

//ROUTES THAT REQUIRES PERMISSIONS
Route::middleware(['auth:sanctum', 'IsOwnerOrMod'])->group(function () {
    //UPDATE TIME
    Route::post('/time/{campaignId}/update', [TimeController::class, 'update']);

    //GRID OPTIONS (ADD, REMOVE, RESET TABLE AND UPDATE HP/COORDS)
    Route::post('/campaign/{campaignId}/add-character', [CharacterController::class, 'addCharacter']);
    Route::delete('/campaign/{campaignId}/remove-character/{characterId}', [CharacterController::class, 'removeCharacter']);
    Route::delete('/campaign/{campaignId}/reset-table', [CharacterController::class, 'resetTable']);
    Route::patch('/campaign/{campaignId}/update-hp/{characterId}', [CharacterController::class, 'updateHP']);
    Route::patch('/coords/{campaignId}/update-coords/{pawnId}', [CoordsManager::class, 'update']);

    //GPT CALLS
    Route::post('/generate-name/{campaignId}', [RandomNamesController::class, 'generate']);
    Route::post('/generate-city/{campaignId}', [RandomCityController::class, 'generate']);

    //PROMOTE/DEMOTE CAMPAIGN MEMBERS
    Route::post('/campaign/{campaignId}/promote/{userId}', [CampaignController::class, 'promoteMember']);
    Route::post('/campaign/{campaignId}/demote/{userId}', [CampaignController::class, 'demoteMember']);
});


//OBSOLETE
Route::group(['middleware' => ['role:super-admin|admin']], function() {

    Route::resource('permissions', App\Http\Controllers\PermissionController::class);
    Route::get('permissions/{permissionId}/delete', [App\Http\Controllers\PermissionController::class, 'destroy']);
    Route::resource('roles', App\Http\Controllers\RoleController::class);
    Route::get('roles/{roleId}/delete', [App\Http\Controllers\RoleController::class, 'destroy']);
    Route::get('roles/{roleId}/give-permissions', [App\Http\Controllers\RoleController::class, 'addPermissionToRole']);
    Route::put('roles/{roleId}/give-permissions', [App\Http\Controllers\RoleController::class, 'givePermissionToRole']);
    Route::resource('users', App\Http\Controllers\UserController::class);
    Route::get('users/{userId}/delete', [App\Http\Controllers\UserController::class, 'destroy']);

});

//OBSOLETE
Route::get('/admin-panel', function () {
    $roles = \Spatie\Permission\Models\Role::all();
    $permissions = \Spatie\Permission\Models\Permission::all();
    $users = \App\Models\User::with('roles')->get();
    return view('admin-panel', compact('roles', 'permissions', 'users'));
})->middleware(['auth']);