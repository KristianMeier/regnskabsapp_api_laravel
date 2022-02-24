<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

Route::get('/', [ApiController::class, 'return_all_transactions_in_json']);
Route::post('/', [ApiController::class, 'create_transaction_from_user_input']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
