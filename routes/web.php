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
    Route::get('/campaign/{id}/characters', [CharacterController::class, 'getCharacters']);
    Route::delete('/user/campaigns/{id}', [CampaignController::class, 'delete'])->name('campaigns.delete');
    Route::delete('/user/campaigns/leave/{id}', [CampaignController::class, 'leaveCampaign'])->name('campaigns.leave');
    Route::get('/campaign/{id}', [CampaignController::class, 'sessionLoader'])->name('campaign.show');
    Route::get('/campaigns', [CampaignController::class, 'index'])->name('campaigns.index');
    Route::post('/invitations/respond/{id}', [CampaignController::class, 'respondInvitation'])->name('invitations.respond');
    Route::post('/invitations/send', [CampaignController::class, 'sendInvitation'])->name('invitations.send');
    Route::get('/invitations/check', [CampaignController::class, 'checkInvitations'])->name('invitations.check');
    Route::get('/campaigns', [CampaignController::class, 'show'])->name('campaigns.show');
    Route::post('/add-campaign', [CampaignController::class, 'create'])->name('addCampaign');
    Route::get('/time', [TimeController::class, 'get'])->name('time.get');
    Route::post('/roll', [DiceRollerController::class, 'roll'])->name('rollDice');
    Route::get('/coords/{id}', [CoordsManager::class, 'get'])->name('get-coords');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/campaign/{campaignId}/checkOwnership/{userId}', [CampaignController::class, 'checkOwnership']);
    Route::get("/{id}/isOwner", [Authcontroller::class, "isOwner"])->name("isOwner");
    Route::get("/{id}/isMod", [Authcontroller::class, "isMod"])->name("isMod");
    Route::get('/time/{id}', [TimeController::class, 'getTime'])->name('time.get');
    Route::get('/campaign/{id}/members', [CampaignController::class, 'getMembers']);
    Route::post('/campaign/{id}/track', [CampaignController::class, 'trackUser']);
    Route::get('/sindex', [SearchController::class, 'index']);
    Route::get('/search', [SearchController::class, 'search']);
    Route::get('/details', [SearchController::class, 'details']);

});

Route::middleware(['auth:sanctum', 'IsOwnerOrMod'])->group(function () {
    Route::post('/time/{id}', [TimeController::class, 'update'])->name('time.update');
    Route::post('/campaign/{id}/add-character', [CharacterController::class, 'addCharacter'])->name('addCharacter');
    Route::delete('/campaign/{id}/remove-character/{characterId}', [CharacterController::class, 'removeCharacter'])->name('removeCharacter');
    Route::delete('/campaign/{id}/reset-table', [CharacterController::class, 'resetTable'])->name('resetTable');
    Route::patch('/campaign/{id}/update-hp/{characterId}', [CharacterController::class, 'updateHP'])->name('updateHP');
    Route::patch('/coords/{id}/update-coords/{pawnId}', [CoordsManager::class, 'update'])->name('update-coords');
    Route::post('/generate-name/{id}', [RandomNamesController::class, 'generate'])->name('generate-name');
    Route::post('/generate-city/{id}', [RandomCityController::class, 'generate'])->name('generate-city');
    Route::post('/campaign/{id}/promote/{userId}', [CampaignController::class, 'promoteMember']);
    Route::post('/campaign/{id}/demote/{userId}', [CampaignController::class, 'demoteMember']);
});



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

Route::get('/admin-panel', function () {
    $roles = \Spatie\Permission\Models\Role::all();
    $permissions = \Spatie\Permission\Models\Permission::all();
    $users = \App\Models\User::with('roles')->get();
    return view('admin-panel', compact('roles', 'permissions', 'users'));
})->middleware(['auth']);