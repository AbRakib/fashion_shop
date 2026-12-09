<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/deploy-hook', function () {
    if (request('key') !== env('DEPLOY_KEY')) {
        abort(403, 'Unauthorized');
    }

    Artisan::call('migrate --force');
    Artisan::call('db:seed --force');

    return response()->json([
        'status' => 'success',
        'message' => 'Migrations and seeders executed successfully'
    ]);
});
