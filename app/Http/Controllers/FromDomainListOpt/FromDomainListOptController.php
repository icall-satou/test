<?php

namespace App\Http\Controllers\FromDomainListOpt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\SettingOpt\SettingOptRequest;
use App\Repositories\filter\OptSettingSesDomainListRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class FromDomainListOptController extends Controller
{
    protected $optSettingSesDomainList_repository;

    public function __construct(
        OptSettingSesDomainListRepositoryInterface $optSettingSesDomainList_repository
    ) {
        $this->optSettingSesDomainList_repository = $optSettingSesDomainList_repository;
    }

    /**
     * FROMドメイン一覧画面アクセス時処理
     *
     * @return void
     */
    public function index(SettingOptRequest $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;          // 顧客ID
        $client_code = $request->client_code;   // 顧客コード
        $instance = $request->instance ?? "1";         // インスタンス デフォルト1
        $instance = "postfix-" . $instance;
        $domain_list = [];

        // ミドルウェアでエラーが発生した場合
        // 管理コードチェック・MongoDB接続設定のエラー
        if (session()->has('fatal_error')) {
            return view('setting_opt.index')
                ->withErrors(['errors' => '情報の取得に失敗しました。'])
                ->with('opt_out_method', '0')
                ->with('view_sel_ses_instance_list_flag', false)
                ->with('select_ses_instance', '')
                ->with('client_code', $client_code)
                ->with('emergency_domain_list', []);
        }

        // インスタンスを指定して、ドメイン全てを取得する
        $domain_list_data = $this->optSettingSesDomainList_repository->getDomainListByInstance($client_code, $instance);

        // ドメインが存在する場合
        if (!empty(array_column($domain_list_data->toArray(), 'domain'))) {
            // ins_dateをyyyy-mm-ddに変換
            $domain_list = $domain_list_data->map(function ($domain) {
                if (isset($domain['ins_date'])) {
                    $domain['ins_date'] = date('Y-m-d', strtotime($domain['ins_date']));
                }
                return $domain;
            });
        }

        return view('from_domain_list_opt.index', compact(
            'domain_list',
        ));
    }

    /**
     * ドメイン名をコピーするモーダル
     *
     * @param Request $request リクエスト
     * @return void
     */
    public function copyDomain(Request $request)
    {
        $all_domain = $request->allDomain;
        return view('from_domain_list_opt.modal_domain_list_copy', compact('all_domain'));
    }
}
