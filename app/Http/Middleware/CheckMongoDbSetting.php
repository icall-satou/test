<?php

namespace App\Http\Middleware;

use Closure;
use App\Libs\CommonMongoDBClass;
use App\Libs\CommonUtil;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class CheckMongoDbSetting
{
    protected $M_ClientCode_repository;

    public function __construct(
        M_ClientCodeRepositoryInterface $M_ClientCode_repository
    ) {
        $this->M_ClientCode_repository = $M_ClientCode_repository;
    }

    public function handle($request, Closure $next)
    {
        $user = Auth::user();
        $client_id = $user->client_id;
        $client_code = $request->client_code;   // 管理コード

        // 顧客コードデータを取得
        $client_code_data_sel = $this->M_ClientCode_repository->makeClientCodeSel($client_id, config('const.USE_OPTPLUS_COLUMN_NAME'));

        try {
            // 管理コードのチェック
            $client_code = CommonUtil::checkClientCode($client_code, $client_code_data_sel, $client_id, $request);

            // ログイン中の顧客のopt+のMongoDBの接続設定があるか確認
            $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
            CommonMongoDBClass::checkDbConnectionSetting($db_connection_name);

            // 接続設定が正常な場合は、エラーメッセージをクリア
            session()->forget('fatal_error');
        } catch (\Exception $e) {
            // 他顧客のデータを閲覧しようとしている場合
            session()->flash('fatal_error', $e->getMessage());
        }

        // client_codeをリクエストに追加
        $request->merge(['client_code' => $client_code]);
        // 管理コードデータをグローバルに追加
        View::share('client_code_data_sel', $client_code_data_sel);

        // 接続設定がある場合はルーティングの続きへ
        return $next($request);
    }
}
