<?php

namespace App\Http\Middleware;

use Closure;

use Illuminate\Support\Facades\Auth;

class CheckAdminIp
{
    public function handle($request, Closure $next)
    {
        // アクセスしてきたIPがアイコールIPかどうかのチェック
        if ($request->ip() !== config('const.SYSTEMADMIN_IP')) {
            dump(config('const.SYSTEMADMIN_IP'));
            // アイコールIPでない場合はエラー画面にリダイレクト
            return abort(403);
        }
        // アイコールIPだった場合はルーティングの続きへ
        return $next($request);
    }
}
