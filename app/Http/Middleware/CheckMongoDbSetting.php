<?php

namespace App\Http\Middleware;

use Closure;
use App\Libs\CommonMongoDBClass;
use App\Libs\CommonUtil;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepository;
use Illuminate\Support\Facades\Auth;

class CheckMongoDbSetting
{
    public function handle($request, Closure $next)
    {
        $user = Auth::user();
        $client_id = $user->client_id;
        $client_code = $request->client_code;   // 管理コード

        // 顧客コードデータを取得
        $client_code_data_sel = M_ClientCodeRepository::makeClientCodeSel($client_id, config('const.USE_OPTPLUS_COLUMN_NAME'));

        // 管理コードのチェック
        try {
            $client_code = CommonUtil::checkClientCode($client_code, $client_code_data_sel);

            // ログイン中の顧客のopt+のMongoDBの接続設定があるか確認
            $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
            CommonMongoDBClass::checkDbConnectionSetting($db_connection_name);

            // 接続設定が正常な場合は、エラーメッセージをクリア
            session()->forget('fatal_error');
        } catch (\Exception $e) {
            // 他顧客のデータを閲覧しようとしている場合
            session()->flash('fatal_error', '他顧客のデータを閲覧しようとしています。');
        }

        // client_codeをリクエストに追加
        $request->merge(['client_code' => $client_code]);

        // 接続設定がある場合はルーティングの続きへ
        return $next($request);
    }
}
