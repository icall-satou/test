<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\API\CheckOptNgWordApi;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::group(['middleware' => 'api_ip_permission'], function () {
    Route::get('/receive_opt_ng_word_api', [CheckOptNgWordApi::class, 'main']);

    // ウォームアップ設定削除API
    Route::post('/delete_warmup_setting', [App\Http\Controllers\API\DeleteWarmupSettingApi::class, 'main']);

    // ウォームアップ設定ステータス更新API
    Route::post('/update_warmup_status', [App\Http\Controllers\API\UpdateWarmupStatusApi::class, 'main']);
});
