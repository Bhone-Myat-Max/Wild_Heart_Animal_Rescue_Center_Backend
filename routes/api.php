<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\RoleController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\AnimalController;
use App\Http\Controllers\API\DonationController;
use App\Http\Controllers\Api\VolunteerController;
use App\Http\Controllers\API\RescueCaseController;
use App\Http\Controllers\API\RescueAssignController;
use App\Http\Controllers\API\RescueMissionController;

// Route::get('/ping', function () {
//     return response()->json([
//         'status' => 'ok',
//         'message' => 'Laravel API is working'
//     ]);
// });

Route::post('/auth/login', [AuthController::class , 'login']);
#User
Route::apiResource('/users', UserController::class);
Route::middleware('auth:api')->group(function () {
    Route::put('/user/update-profile', [UserController::class, 'updateProfile']);
});
#Volunteer API
//product
Route::get('volunteers/accepted',[VolunteerController::class, 'acceptedVolunteer']);
Route::get('volunteers/pending',[VolunteerController::class, 'pendingVolunteer']);
Route::get('volunteers',[VolunteerController::class, 'index']);
Route::get('volunteers/{id}',[VolunteerController::class, 'show']);
Route::post('volunteers', [VolunteerController::class, 'store']);
Route::post('volunteers/{id}',[VolunteerController::class, 'update']);
Route::post('volunteers/{id}/status-update',[VolunteerController::class, 'statusUpdate']);
Route::delete('volunteers/{id}',[VolunteerController::class, 'delete']);


// Route::apiResource('/volunteers', VolunteerController::class);
Route::apiResource('/rescuecases', RescueCaseController::class);
Route::put('rescuecase/{id}/complete',[RescueCaseController::class, 'complete']);

Route::apiResource('/donations', DonationController::class);
Route::apiResource('/rescue_assign', RescueAssignController::class);
Route::apiResource('/animals', AnimalController::class);
Route::apiResource('/animals', AnimalController::class);
Route::apiResource('/roles', RoleController::class);


//RescueMission route
Route::apiResource('/rescueMission', RescueMissionController::class);
// Route::apiResource('/rescueMission', RescueMissionController::class);
