<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SpotifyChartController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// เส้นทางสำหรับดูกราฟ
Route::get('/spotify-chart', [SpotifyChartController::class, 'index']);