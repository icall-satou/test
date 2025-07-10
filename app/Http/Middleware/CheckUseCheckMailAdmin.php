<?php

namespace App\Http\Middleware;

use Closure;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use App\Libs\CommonCheckUseProductsClass;
use App\Libs\CommonUtil;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepository;

class CheckUseCheckMailAdmin
{
    const USE_CHECK_MAIL_FLAG = 1;        // CHECK+を利用している場合のフラグ

    public function handle($request, Closure $next)
    {
        $user = Auth::user();
        $client_id = $user->client_id;
        $client_code = $request->client_code;

        // 管理コードデータを取得
        $client_code_data_sel = M_ClientCodeRepository::makeClientCodeSel($client_id);

        try {
            // 管理コードのチェック
            $client_code = CommonUtil::checkClientCode($client_code, $client_code_data_sel, $client_id, $request);
            // アイコールIPでない場合
            if (!$this->checkIp($user)) {
                // CHECK+の契約状況を確認
                $usage_status = CommonCheckUseProductsClass::checkProductsUsage($client_id, config('const.USE_CHECKMAIL_ADMIN_COLUMN_NAME'));

                if ($usage_status !== self::USE_CHECK_MAIL_FLAG) {
                    // CHECK+の契約がない場合
                    throw new \Exception('CHECK+の契約が必要です。');
                }
            }

            // 接続設定が正常な場合は、エラーメッセージをクリア
            session()->forget('fatal_error');
        } catch (\Exception $e) {
            session()->flash('fatal_error', $e->getMessage());
        }

        // client_codeをリクエストに追加
        $request->merge(['client_code' => $client_code]);
        // 管理コードデータをグローバルに追加
        View::share('client_code_data_sel', $client_code_data_sel);

        return $next($request);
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
