<?php

namespace App\Http\Controllers\SettingOpt;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingOpt\SettingOptRequest;
use App\Http\Requests\SettingOpt\SettingOptUpdateRequest;
use App\Repositories\filter\OptSettingRepositoryInterface;
use App\Repositories\filter\TransferSendSettingRepositoryInterface;
use App\Repositories\filter\OptSettingSesDomainRepositoryInterface;
use App\Repositories\filter\OptSettingSesDomainListRepositoryInterface;
use App\Libs\CommonStringClass;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SettingOptController extends Controller
{
    protected $optSetting_repository;
    protected $transferSendSetting_repository;
    protected $optSettingSesDomain_repository;
    protected $optSettingSesDomainList_repository;

    public function __construct(
        OptSettingRepositoryInterface $optSetting_repository,
        TransferSendSettingRepositoryInterface $transferSendSetting_repository,
        OptSettingSesDomainRepositoryInterface $optSettingSesDomain_repository,
        OptSettingSesDomainListRepositoryInterface $optSettingSesDomainList_repository
    ) {
        $this->optSetting_repository = $optSetting_repository;
        $this->transferSendSetting_repository = $transferSendSetting_repository;
        $this->optSettingSesDomain_repository = $optSettingSesDomain_repository;
        $this->optSettingSesDomainList_repository = $optSettingSesDomainList_repository;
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

        // オプトアウト設定を取得
        $opt_setting = $this->optSetting_repository->getOptSetting($client_code);

        // 転送機能の利用フラグ取得（transfer_send_settingコレクションの全キャリアをチェック）
        $transfer_flag = $this->transferSendSetting_repository->hasTransferFlag($client_code);

        // オプトアウト形式を取得
        $opt_out_method = $opt_setting["opt_out_method"];

        // 「opt_setting_domain_list」コレクションから、各インスタンス毎に設定できるSESドメインリストを取得
        $opt_setting_domain_list = $this->optSettingSesDomainList_repository->getDomainList($client_code);
        $sel_ses_instance_list = [];    // 「指定回線」項目のプルダウンに表示する選択肢
        $sel_domain_list = [];          // インスタンス毎のドメインリストを表示するプルダウンデータ
        $emergency_domain_list = [];    // 転送用緊急ドメインリスト

        foreach ($opt_setting_domain_list as $value) {
            if (!isset($value["instance"])) {
                // インスタンスの情報が無い場合、スキップ
                continue;
            }

            // 「指定回線」項目のプルダウンに表示する選択肢を取得
            $instance = $value["instance"];                                 // インスタンスを取得
            $instance_number = preg_replace("/[^0-9]/", "", $instance);     // インスタンスの番号を取得
            $instance_select_name = config('const.setting_opt.INSTANCE_SELECT_BASE_NAME') . $instance_number; // プルダウンに表示する選択肢名を取得
            $sel_ses_instance_list[$instance] = $instance_select_name;

            // インスタンス毎のドメインリストを表示するプルダウンデータを取得
            if (isset($value["domain"])) {
                $sel_domain_list[$instance][$value["domain"]] = $value["domain"]; // キーもドメインを設定しないとselect2が動作しない
            }

            // 転送用緊急ドメインを取得
            if (isset($value["emergency_domain_flag"]) && $value["emergency_domain_flag"] === true) {
                $emergency_domain_list[$instance][$value["domain"]] = $value["domain"]; // キーもドメインを設定しないとselect2が動作しない
            }
        }

        $instance_array = array_keys($sel_domain_list); // インスタンスの配列

        foreach ($instance_array as $instance) {
            if (empty($emergency_domain_list[$instance])) {
                // 緊急ドメインリストが未設定の場合、domainの0番目のドメインを緊急ドメインとする
                $emergency_domain_list[$instance] = [];
            }
        }

        // インスタンス・キャリア毎に設定中のドメインデータを取得
        $select_ses_instance = array_key_first($sel_ses_instance_list); // 「指定回線」項目で指定したインスタンス（デフォルトは先頭の選択肢）
        if (session()->has('setting_opt')) {
            // セッションから「指定回線」項目で指定したインスタンスを取得
            $session = $request->session()->get('setting_opt');
            $select_ses_instance = $session['select_ses_instance'];
            $request->session()->forget('setting_opt');
        }

        // 「指定回線」項目を表示するかどうかの判定
        $view_sel_ses_instance_list_flag = false;   // 「指定回線」項目を表示するかどうかのフラグ（true：表示する, false：表示しない）
        if (count($sel_ses_instance_list) > 1) {
            // 「opt_setting_domain_list」コレクションのインスタンスの種類が2種類以上の場合、「指定回線」項目を表示する
            $view_sel_ses_instance_list_flag = true;
        }

        // 「opt_setting_domain」コレクションからデータを取得
        $opt_setting_domain = $this->optSettingSesDomain_repository->getDomain($client_code);
        $opt_setting_domain_each_carrier = [];  // 各キャリアのドメイン設定を格納する配列
        foreach ($opt_setting_domain as $value) {
            if (!in_array($value["carrier"], config('const.CARRIER_LIST'))) {
                // CARRIER_LISTに存在しないキャリアリストの場合はスキップ
                continue;
            }

            $instance = $value["instance"]; // インスタンス
            $carrier = $value["carrier"];   // キャリア
            foreach ($value["domain"] as $domain) {
                // インスタンス・キャリア毎に設定中のドメインデータを格納
                $opt_setting_domain_each_carrier[$instance][$carrier][] = $domain;
            }
        }

        return view('setting_opt.index', compact(
            'client_code',
            'opt_out_method',
            'view_sel_ses_instance_list_flag',
            'sel_ses_instance_list',
            'select_ses_instance',
            'sel_domain_list',
            'opt_setting_domain_each_carrier',
            'emergency_domain_list',
            'transfer_flag'
        ));
    }

    /**
     * OPT+設定画面更新時の処理
     *
     * @param SettingOptUpdateRequest $request
     * @return void
     */
    public function update(SettingOptUpdateRequest $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;          // 顧客ID
        $client_code = $request->client_code;   // 顧客コード

        // ミドルウェアでエラーが発生した場合
        // 管理コードチェック・MongoDB接続設定のエラー
        if (session()->has('fatal_error')) {
            return redirect()->back()->withErrors(['errors' => '設定に失敗しました。']);
        }

        // フォームのデータを取得
        $opt_out_method = $request->opt_out_method;         // オプトアウト形式
        $select_ses_instance = $request->sel_ses_instance;  // 指定回線
        $message = "設定が完了しました。";                  // 設定完了時に表示するメッセージ

        // 各キャリア毎のFromドメイン設定を更新する
        $select_domain_list = [];   // 更新するFromドメイン設定
        foreach (config('const.CARRIER_LIST') as $key => $carrier) {
            // 各キャリアに設定したFromドメインを取得
            $carrier_name = CommonStringClass::replacePeriodToUnderscore($carrier);             // name属性部分の「.」は「_」に変換されるため、合わせる
            $sel_domain_list_name = 'sel_domain_list_' . $select_ses_instance . $carrier_name;  // name属性取得
            $select_domain_list[$carrier] = $request->$sel_domain_list_name;                    // 各キャリアに設定したFromドメインを取得
        }

        try {
            DB::beginTransaction();

            // オプト設定を更新する
            $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
            $update_data = [
                'opt_out_method' => $opt_out_method,
                'upd_date' => Carbon::now()->format('Y-m-d H:m:s')
            ];

            // 顧客ID、顧客コードに合わせて新規DB接続
            $opt_setting_query = DB::connection($db_connection_name)->table('opt_setting');
            // 転送機能の利用フラグ取得（transfer_send_settingコレクションの全キャリアをチェック）
            $transfer_flag = $this->transferSendSetting_repository->hasTransferFlag($client_code);
            // データ更新
            $opt_setting_query->update($update_data);


            // 指定インスタンスの各キャリアに設定するドメインを更新する
            foreach ($select_domain_list as $carrier => $domain) {
                // 顧客ID、顧客コードに合わせて新規DB接続
                $opt_setting_ses_domain_query = DB::connection($db_connection_name)->table('opt_setting_ses_domain');

                $opt_setting_ses_domain_query->where('instance', "=", $select_ses_instance);
                if (isset(config('const.OPT_SETTING_SES_DOMAIN_UPDATE')[$carrier])) {
                    // 他キャリアも同様の内容で更新する場合
                    $opt_setting_ses_domain_query->whereIn('carrier', config('const.OPT_SETTING_SES_DOMAIN_UPDATE')[$carrier]);
                } else {
                    // それ以外
                    $opt_setting_ses_domain_query->where('carrier', "=", $carrier);
                }
                $opt_setting_ses_domain_query->update([
                    "domain" => $domain,
                    "upd_date" => Carbon::now()->format('Y-m-d H:m:s')
                ]);
            }

            if (!empty($transfer_flag)) {
                // 転送用緊急ドメインの更新
                $emergency_domain_list_name = 'emergency_domain_' . $select_ses_instance;
                $emergency_domain_list = $request->$emergency_domain_list_name;

                // 顧客ID、顧客コードに合わせて新規DB接続
                $connection = DB::connection($db_connection_name);

                // 更新前の緊急ドメイン一覧を取得
                $old_emergency_domains = $connection->table('opt_setting_ses_domain_list')
                    ->where('instance', '=', $select_ses_instance)
                    ->where('emergency_domain_flag', '=', true)
                    ->pluck('domain')
                    ->toArray();

                // 新しい緊急ドメインと古い緊急ドメインの差分を取得
                // 第一引数に有って第二引数に無いドメインを取得
                $domains_to_set_true = array_diff($emergency_domain_list, $old_emergency_domains);
                $domains_to_set_false = array_diff($old_emergency_domains, $emergency_domain_list);

                // 新たにtrueに設定するドメインを一括更新
                if (!empty($domains_to_set_true)) {
                    $connection->table('opt_setting_ses_domain_list')
                        ->where('instance', '=', $select_ses_instance)
                        ->whereIn('domain', $domains_to_set_true)
                        ->update([
                            'emergency_domain_flag' => true,
                            'upd_date' => Carbon::now()->format('Y-m-d H:i:s')
                        ]);
                }

                // trueからfalseに設定するドメインを一括更新
                if (!empty($domains_to_set_false)) {
                    $connection->table('opt_setting_ses_domain_list')
                        ->where('instance', '=', $select_ses_instance)
                        ->whereIn('domain', $domains_to_set_false)
                        ->update([
                            'emergency_domain_flag' => false,
                            'upd_date' => Carbon::now()->format('Y-m-d H:i:s')
                        ]);
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['errors' => '設定に失敗しました。']);
        }

        // セッションに条件を保存
        $request->session()->put('setting_opt', [
            'select_ses_instance' => $select_ses_instance,
        ]);

        return $this->redirectWithTabId('setting_opt.index', compact(
            'client_code',
            'opt_out_method'
        ))->with('message', $message);
    }
}
