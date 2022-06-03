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
    Route::group(['middleware' => 'ip_permission'], function() {

        Route::get('/', function () {
            return view('home');
        })->name('home');

        Route::get('/spotter', [App\Http\Controllers\Spotter\IndexController::class,'index'])->name('spotter.index');

        Route::get('/spotter/detail/{log_id}', [App\Http\Controllers\Spotter\DetailController::class,'index'])->name('spotter.detail');

        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');
    });
});

// 存在しないURLは404ページにリダイレクト。
Route::fallback(function(){
    abort(404);
});

require __DIR__.'/auth.php';
