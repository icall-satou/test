<?php

namespace App\Http\Middleware;

use Closure;

use Illuminate\Support\Facades\Auth;

class CheckRoot
{
    protected $user;

    public function handle($request, Closure $next)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        // 顧客IDからアイコールのアカウントかチェック
        if (!in_array($client_id, config('const.ROOT_CLIENT_LIST'))) {
            // アイコールのアカウントでない場合はエラー画面にリダイレクト
            return abort(403);
        }

        // アイコールのアカウントだった場合はルーティングの続きへ
        return $next($request);
    }
}
