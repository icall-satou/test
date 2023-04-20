<?php

namespace App\Http\Middleware;

use Closure;

use Illuminate\Support\Facades\Auth;
use App\Libs\CommonCheckUseProductsClass;

class CheckUseCleanplusAdmin
{
    const USE_CLEAN_FLAG = 1;        // CLEAN+を利用している場合のフラグ

    public function handle($request, Closure $next)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        // CLEAN+の契約状況を確認
        $usage_status = CommonCheckUseProductsClass::checkProductUsageByClientCode($client_id, config('const.USE_CLEANPLUS_COLUMN_NAME'));

        if ($usage_status == self::USE_CLEAN_FLAG) {
            // CLEAN+契約中の場合はルーティングの続きへ
            return $next($request);
        } else {
            // 未契約の場合はエラー画面へリダイレクト
            return abort(403);
        }
    }
}
