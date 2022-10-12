<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// ログイン認証
Route::group(['middleware' => 'auth'], function() {
    // 閲覧IPでのアクセス制限
    Route::group(['middleware' => 'ip_permission', 'namespace' => 'App\Http\Controllers'], function() {

        Route::get('/', 'ReceiveCheck\IndexController@index')->name('receive_check.index');
        Route::get('/home', 'ReceiveCheck\IndexController@index')->name('receive_check.index');

        Route::get('/receive_check', 'ReceiveCheck\IndexController@index')->name('receive_check.index');
        Route::post('/receive_check', 'ReceiveCheck\IndexController@index')->name('receive_check.index');

        Route::get('/receive_total', 'ReceiveTotal\TotalController@index')->name('receive_total.index');
        Route::get('/receive_total/{search_type}/{search_date}', 'ReceiveTotal\TotalController@index')->name('receive_total.index');
        Route::post('/receive_total', 'ReceiveTotal\TotalController@index')->name('receive_total.index');

        Route::get('/receive_check/detail/{log_id}/{type}', 'ReceiveCheck\DetailController@index')->name('receive_check.detail');

        Route::get('/setting', 'Setting\SettingController@index')->name('setting.index');
        Route::post('/setting', 'Setting\SettingController@saveSetting')->name('setting.index');

        // アイコールIPのみアクセス可
        Route::middleware('check_adminip')->group(function () {
            Route::get('/client_manage', 'ClientManage\ClientManageController@index')->name('client_manage.index');
            Route::post('/client_manage', 'ClientManage\ClientManageController@index')->name('client_manage.index');
            Route::get('/client_manage/{account_id}', 'ClientManage\ClientManageController@index')->name('client_manage.index');
        });
    });
});

// 存在しないURLは404ページにリダイレクト。
Route::fallback(function(){
    abort(404);
});

require __DIR__.'/auth.php';
