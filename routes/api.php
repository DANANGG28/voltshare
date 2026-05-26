<?php

use Illuminate\Support\Facades\Route;

Route::post('/meter/update', function () {
    return response()->json(['message' => 'meter endpoint placeholder'], 501);
})->middleware('auth:sanctum');

Route::post('/webhooks/xendit', function () {
    return response()->json(['message' => 'webhook endpoint placeholder'], 501);
});
