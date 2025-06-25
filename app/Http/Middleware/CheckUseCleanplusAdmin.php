<?php

namespace App\Http\Middleware;

use Closure;

use Illuminate\Support\Facades\View;
use App\Libs\CommonUtil;
use App\Libs\CommonCheckUseProductsClass;
use Illuminate\Support\Facades\Auth;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;

class CheckUseCleanplusAdmin
{
    protected $M_ClientCode_repository;
    const USE_CLEAN_FLAG = 1;        // CLEAN+を利用している場合のフラグ

    public function __construct(
        M_ClientCodeRepositoryInterface $M_ClientCode_repository
    ) {
        $this->M_ClientCode_repository = $M_ClientCode_repository;
    }

    public function handle($request, Closure $next)
    {
        $user = Auth::user();
        $client_id = $user->client_id;
        $client_code = $request->client_code;  // 管理コード

        // 顧客コードデータを取得
        $client_code_data_sel = $this->M_ClientCode_repository->makeClientCodeSel($client_id, config('const.USE_CLEANPLUS_COLUMN_NAME'));

        try {
            // 管理コードのチェック
            $client_code = CommonUtil::checkClientCode($client_code, $client_code_data_sel, $client_id, $request);

            // CLEAN+の契約状況を確認
            $usage_status = CommonCheckUseProductsClass::checkProductUsageByClientCode($client_id, config('const.USE_CLEANPLUS_COLUMN_NAME'));

            if ($usage_status === self::USE_CLEAN_FLAG) {
                // 接続設定が正常な場合は、エラーメッセージをクリア
                session()->forget('fatal_error');
            } else {
                // 未契約の場合はエラー画面へリダイレクト
                session()->flash('fatal_error', 'CLEAN+の契約がありません。');
            }
        } catch (\Exception $e) {
            // 他顧客のデータを閲覧しようとしている場合
            session()->flash('fatal_error', $e->getMessage());
        }

        // client_codeをリクエストに追加
        $request->merge(['client_code' => $client_code]);
        // 管理コードデータをグローバルに追加
        View::share('client_code_data_sel', $client_code_data_sel);

        // CLEAN+契約中の場合はルーティングの続きへ
        return $next($request);
    }
}
