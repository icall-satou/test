<?php

namespace App\Http\Middleware;

use Closure;

use Illuminate\Support\Facades\Auth;

class CheckMongoDbSetting
{
    public function handle($request, Closure $next)
    {
        $user = Auth::user();
        $client_id = $user->client_id;
        $db_connection_name = config('database.filter').$client_id;

        // ログイン中の顧客のopt+のMongoDBの接続設定があるか確認
        if (empty(config('database.connections.'.$db_connection_name))) {
            // 接続設定が無い場合はエラー画面にリダイレクト
            return abort(403);
        }
        // 接続設定がある場合はルーティングの続きへ
        return $next($request);
    }
}
