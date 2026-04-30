<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
Route::get('/test', function () {
    return response()->json(['message' => 'API is working']);
});

Route::get('/users', function () {
    $users = DB::table('users')->limit(10)->get();
    return response()->json([
        'total_users' => DB::table('users')->count(),
        'sample_users' => $users
    ]);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
