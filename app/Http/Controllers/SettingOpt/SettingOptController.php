<?php

namespace App\Http\Controllers\SettingOpt;

use App\Http\Controllers\Controller;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingOptController extends Controller
{
    protected $M_ClientCode_repository;

    public function __construct(M_ClientCodeRepositoryInterface $M_ClientCode_repository)
    {
        $this->M_ClientCode_repository = $M_ClientCode_repository;
    }

    /**
     * Opt+設定画面アクセス時処理
     *
     * @return void
     */
    public function index(Request $request)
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

        return view('setting_opt.index', compact('client_code_data_sel', 'client_code'));
    }
}
