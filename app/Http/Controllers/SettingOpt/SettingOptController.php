<?php

namespace App\Http\Controllers\SettingOpt;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingOpt\SettingOptRequest;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;
use App\Repositories\filter\OptSettingRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class SettingOptController extends Controller
{
    protected $M_ClientCode_repository;
    protected $optSetting_repository;

    public function __construct(M_ClientCodeRepositoryInterface $M_ClientCode_repository, OptSettingRepositoryInterface $optSetting_repository)
    {
        $this->M_ClientCode_repository = $M_ClientCode_repository;
        $this->optSetting_repository = $optSetting_repository;
    }

    /**
     * OPT+設定画面アクセス時処理
     *
     * @return void
     */
    public function index(SettingOptRequest $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;          // 顧客ID
        $client_code = $request->client_code;   // 顧客コード

        // 顧客コードデータを取得
        $client_code_data_sel = $this->M_ClientCode_repository->makeClientCodeSel($client_id, config('const.USE_OPTPLUS_COLUMN_NAME'));
        if (!$client_code) {
            // アクセス時で顧客コードのプルダウンの選択がされていない場合、初めの選択肢を顧客コードの値として使用
            reset($client_code_data_sel);
            $client_code = key($client_code_data_sel);
        } elseif (!in_array($client_code, array_keys($client_code_data_sel))) {
            // 他顧客のOPT+設定を閲覧しようとしている場合は403ページにリダイレクト
            abort(403);
        }

        // オプトアウト設定を取得
        $opt_setting = $this->optSetting_repository->getOptSetting($client_code);

        // オプトアウト形式を取得
        $opt_out_method = $opt_setting["opt_out_method"];

        return view('setting_opt.index', compact(
            'client_code_data_sel',
            'client_code',
            'opt_out_method'
        ));
    }

    /**
     * OPT+設定画面更新時の処理
     *
     * @param SettingOptRequest $request
     * @return void
     */
    public function update(SettingOptRequest $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;          // 顧客ID
        $client_code = $request->client_code;   // 顧客コード

        // 顧客コードデータを取得
        $client_code_data_sel = $this->M_ClientCode_repository->makeClientCodeSel($client_id, config('const.USE_OPTPLUS_COLUMN_NAME'));
        if (!in_array($client_code, array_keys($client_code_data_sel))) {
            // 他顧客のOPT+設定を閲覧しようとしている場合は403ページにリダイレクト
            abort(403);
        }

        // フォームのデータを取得
        $opt_out_method = $request->opt_out_method;   // オプトアウト形式
        $message = "設定が完了しました。";              // 設定完了時に表示するメッセージ

        // オプト設定を更新する
        $update_data = [
            'opt_out_method' => $opt_out_method
            , 'upd_date' => Carbon::now()->format('Y-m-d H:m:s')
        ];
        $this->optSetting_repository->updateOptSetting($client_code, $update_data);

        return redirect()->route('setting_opt.index', compact(
            'client_code_data_sel',
            'client_code',
            'opt_out_method'
        ))->with('message', $message);
    }
}
