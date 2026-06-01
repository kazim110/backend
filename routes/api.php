<?php

use App\Http\Controllers\AuthorizationController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/user', function (Request $request) {
    $user = $request->user();
    $user->load('roles', 'permissions');

    return [
        'id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
        'roles' => $user->getRoleNames()->values(),
        'permissions' => $user->getAllPermissions()->pluck('name')->values(),
    ];
})->middleware('auth:sanctum');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/roles', [AuthorizationController::class, 'roles'])->middleware('permission:roles.view');
    Route::post('/roles', [AuthorizationController::class, 'storeRole'])->middleware('permission:roles.create');
    Route::put('/roles/{role}', [AuthorizationController::class, 'updateRole'])->middleware('permission:roles.update');
    Route::delete('/roles/{role}', [AuthorizationController::class, 'destroyRole'])->middleware('permission:roles.delete');

    Route::get('/permissions', [AuthorizationController::class, 'permissions'])->middleware('permission:permissions.view');
    Route::post('/permissions', [AuthorizationController::class, 'storePermission'])->middleware('permission:permissions.create');
    Route::delete('/permissions/{permission}', [AuthorizationController::class, 'destroyPermission'])->middleware('permission:permissions.delete');

    Route::put('/users/{user}/roles', [AuthorizationController::class, 'syncUserRoles'])->middleware('permission:users.assign_roles');
});
