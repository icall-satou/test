<?php

namespace App\Http\Middleware;

use Closure;

use Illuminate\Support\Facades\Auth;
use App\Libs\CommonCheckUseProductsClass;

class CheckUseCheckMailAdmin
{
    const USE_CHECK_MAIL_FLAG = 1;        // CHECK+を利用している場合のフラグ

    public function handle($request, Closure $next)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        if ($this->checkIp($user)) {
            // アイコールIPの場合はルーティングの続きへ
            return $next($request);
        }

        // CHECK+の契約状況を確認
        $usage_status = CommonCheckUseProductsClass::checkProductsUsage($client_id, config('const.USE_CHECKMAIL_ADMIN_COLUMN_NAME'));

        if ($usage_status == self::USE_CHECK_MAIL_FLAG) {
            // CHECK+契約中の場合はルーティングの続きへ
            return $next($request);
        } else {
            // 未契約の場合はエラー画面へリダイレクト
            return abort(403);
        }
    }

    /**
     * ログイン中のアカウントがアイコールIPかどうか確認する処理
     *
     * @param   object $user    ログイン中のユーザー情報
     * @return  bool            true：アイコールIP、 false：アイコールIP以外
     */
    private function checkIp($user)
    {
        $ip = $user->ipchk();
        return $ip == config('const.SYSTEMADMIN_IP');
    }
}
