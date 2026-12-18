<?php

use App\Http\Controllers\Api\V1\KrsApiController;
use App\Http\Controllers\Api\V1\MataKuliahApiController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/login', function (Request $request) {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required']);
        $user = User::where('email', $data['email'])->first();
        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json(['success' => false, 'message' => 'Kredensial tidak valid.', 'data' => null], 401);
        }
        $token = $user->createToken('api-token')->plainTextToken;
        return response()->json([
            'success' => true,
            'message' => 'Login API berhasil.',
            'data' => ['token' => $token, 'role' => $user->role],
        ], 200);
    });

    // Public read untuk dashboard fetch() demo
    Route::get('/mata-kuliah', [MataKuliahApiController::class, 'index']);
    Route::get('/mata-kuliah/{id}', [MataKuliahApiController::class, 'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/mata-kuliah', [MataKuliahApiController::class, 'store']);
        Route::put('/mata-kuliah/{id}', [MataKuliahApiController::class, 'update']);
        Route::delete('/mata-kuliah/{id}', [MataKuliahApiController::class, 'destroy']);
        Route::post('/krs/ambil', [KrsApiController::class, 'ambilKrs']);
        Route::get('/mahasiswa/{id}/ips', [KrsApiController::class, 'hitungIps']);
    });
});
