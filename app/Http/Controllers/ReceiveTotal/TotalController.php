<?php

namespace App\Http\Controllers\ReceiveTotal;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReceiveTotal\TotalRequest;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;
use App\Repositories\iPAX_SELECT\L_TotalMailByTimeRepositoryInterface;
use App\Repositories\iPAX_SELECT\L_TotalMailDailyRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\FromDomainGroup\D_FromDomainGroupRepositoryInterface;

use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TotalController extends Controller
{
    protected $M_ClientCode_repository;
    protected $L_TotalMailByTime_repository;
    protected $L_TotalMailDaily_repository;
    protected $D_FromDomainGroup_repository;

    //クラス定数
    const SEARCH_TYPE_BY_TIME = "by_time";      // 時間別指定
    const SEARCH_TYPE_DAILY = "daily";          // 日別指定

    const HEADER_KEY_BY_TIME = "time_period";   // 時間別集計データの時間帯のキー
    const HEADER_KEY_DAILY = "day_period";      // 日別集計データの日にちのキー

    public function __construct(
        M_ClientCodeRepositoryInterface $M_ClientCode_repository,
        L_TotalMailDailyRepositoryInterface $L_TotalMailDaily_repository,
        L_TotalMailByTimeRepositoryInterface $L_TotalMailByTime_repository,
        D_FromDomainGroupRepositoryInterface $D_FromDomainGroup_repository
    )
    {
        $this->M_ClientCode_repository = $M_ClientCode_repository;
        $this->L_TotalMailDaily_repository = $L_TotalMailDaily_repository;
        $this->L_TotalMailByTime_repository = $L_TotalMailByTime_repository;
        $this->D_FromDomainGroup_repository = $D_FromDomainGroup_repository;
    }

    public function index(TotalRequest $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;  // 顧客id

        //検索フォームを折り畳むかのフラグ(trueで畳む)
        $search_form_close_flag = false;

        //検索フォームで入力した条件
        $search_type = self::SEARCH_TYPE_BY_TIME;                           // 検索タイプ(デフォルトで時間別を指定する)
        $search_date = "";                                                  // 検索日
        $from_domain_group = [];                                            // FROMドメイングループ
        $from_domain = "";                                                  // FROMドメイン
        $spam_flag = config("const.receive_total.SPAM_FLAG_DEFAULT_VALUE"); // 迷惑メール判定
        $client_code = $request->client_code;                               // 顧客コード

        // 顧客ID別の顧客コード一覧プルダウンデータを取得
        $client_code_data_sel = $this->M_ClientCode_repository->makeClientCodeSel($client_id);
        if ($client_code && !in_array($client_code, array_keys($client_code_data_sel))) {
            // 他顧客の着弾集計を閲覧しようとしている場合は403ページにリダイレクト
            abort(403);
        }

        $method = $request->method();
        // 初回アクセス・ページ移動
        if ($method == "GET") {
            // ボタンで条件を変更して集計結果を確認、または顧客コードを変更した場合
            if (!empty($request->search_type) || $client_code) {
                // セッションから検索条件を取得
                $session = $request->session()->get('receive_total_search');
                if (!empty($session)) {
                    //検索フォームを折り畳むかのフラグ(trueで畳む)
                    $search_form_close_flag = true;

                    $from_domain_group = $session['from_domain_group'];
                    $from_domain = $session['from_domain'];
                    $spam_flag = $session['spam_flag'];
                }
                if (!empty($request->search_type)) {
                    $search_type = $request->search_type;
                    if ($search_type === self::SEARCH_TYPE_BY_TIME) {
                        $search_date = Carbon::parse($request->search_date)->format('Y-m-d');
                    } elseif ($search_type === self::SEARCH_TYPE_DAILY) {
                        $search_date = Carbon::parse($request->search_date)->format('Y-m');
                    }
                } else {
                    $search_type = $session['search_type'];
                    $search_date = $session["search_date"];
                }
            } else {
                // 初回アクセス
                $request->session()->forget('receive_total_search');

                // アクセス時で顧客コードのプルダウンの選択がされていない場合、初めの選択肢を顧客コードの値として使用
                reset($client_code_data_sel);
                $client_code = key($client_code_data_sel);

                // セッションに検索条件を保存
                $request ->session()->put('receive_total_search', [
                    'from_domain_group' => $from_domain_group,
                    'from_domain' => $from_domain,
                    'search_type' => $search_type,
                    'search_date' => $search_date,
                    'spam_flag' => $spam_flag,
                    'client_code' => $client_code,
                ]);
            }
        // 検索
        } elseif ($method == "POST") {
            //検索フォームを折り畳むかのフラグ(trueで畳む)
            $search_form_close_flag = true;

            // フォームから検索条件を取得
            $from_domain_group = $request->from_domain_group;   // FROMドメイングループ
            $from_domain = $request->from_domain;               // FROMドメイン
            $client_code = $request->client_code;               // 顧客コード
            $search_type = $request->search_type;               // 検索タイプ
            $search_date = $request->search_date;               // 検索日
            $spam_flag = $request->spam_flag;                   // 迷惑メール判定

            if (!empty($search_date)) {
                // 検索時間データを整形
                if ($search_type === self::SEARCH_TYPE_BY_TIME) {
                    $search_date = Carbon::parse($request->search_date)->format('Y-m-d');
                } elseif ($search_type === self::SEARCH_TYPE_DAILY) {
                    $search_date = Carbon::parse($request->search_date)->format('Y-m');
                }
            }

            // セッションに検索条件を保存
            $request ->session()->put('receive_total_search', [
                'from_domain_group' => $from_domain_group,
                'from_domain' => $from_domain,
                'search_type' => $search_type,
                'search_date' => $search_date,
                'spam_flag' => $spam_flag,
                'client_code' => $client_code,
            ]);
        }

        // 管理コードが選択された場合
        if (intval($request->clientCodeSelector) === 1) {
            // 検索条件を指定しているかのフラグ
            // ※falseで検索フォームを開いたままにする
            $search_form_close_flag = false;
        }

        // 検索日の指定が無い場合、今日の日付を検索条件にしてデータを表示する
        $now_date = Carbon::now()->format('Y-m-d');
        $exec_search_date = "";
        if (!$search_date) {
            $exec_search_date = $now_date;
        } else {
            $exec_search_date = $search_date;
        }

        // FROMドメイングループに登録されているFROMドメインリストを取得
        $from_domain_group_ary = [];
        if (!empty($from_domain_group)) {
            $from_domain_group_data = $this->D_FromDomainGroup_repository->getByIds($client_code, $from_domain_group);
            if (!$from_domain_group_data->isEmpty()) {
                foreach ($from_domain_group_data as $data) {
                    $from_domain_group_ary = array_merge($from_domain_group_ary, $data->from_domain_list_ary);
                }
            }
        }

        // FROMドメイン（テキストエリア）を整形して配列化
        $from_domain_list = [];
        if (!empty($from_domain)) {
            $tmp_from_domain_list = str_replace(array("\r\n", "\r", "\n", "\\r\\n", "\\r", "\\n"), "\\n", $from_domain);
            $tmp_from_domain_list = explode("\\n", $tmp_from_domain_list);
            $tmp_from_domain_list = array_map('trim', $tmp_from_domain_list);
            // 空要素を除外する
            $tmp_from_domain_list = array_filter($tmp_from_domain_list, 'strlen');
            // ドメインを全て小文字に統一する
            $from_domain_list = array_map('strtolower', $tmp_from_domain_list);
        }

        $total_data = [];           // 着弾集計データ
        $header_key = "";           // 着弾集計データから時間帯、または日を取得するためのキー
        $display_date = "";         // 着弾集計画面に表示する検索日
        $next_result_date = "";     // 「1日後」「来月」ボタンで使用する検索日
        $previous_result_date = ""; // 「1日前」「先月」ボタンで使用する検索日
        $start_of_heading = null;   // 一番左端の列の始まりの値
        $end_of_heading = null;     // 一番左端の列の終わりの値
        if ($search_type === self::SEARCH_TYPE_BY_TIME) {
            // 時間別の場合、時間別着弾集計データを取得
            $total_data = $this->L_TotalMailByTime_repository->getTotalMailByTime($exec_search_date, $client_code, $from_domain_group_ary, $from_domain_list);
            $header_key = self::HEADER_KEY_BY_TIME;
            $display_date = Carbon::parse($exec_search_date)->format('Y年n月j日');
            $next_result_date = Carbon::parse($exec_search_date)->addDay()->format('Y-n-j');
            $previous_result_date = Carbon::parse($exec_search_date)->subDay()->format('Y-n-j');
            $start_of_heading = 0;
            $end_of_heading = 23;
        } elseif ($search_type === self::SEARCH_TYPE_DAILY) {
            // 日別の場合、日別着弾集計データを取得
            $total_data = $this->L_TotalMailDaily_repository->getTotalMailDaily($exec_search_date, $client_code, $from_domain_group_ary, $from_domain_list);
            $header_key = self::HEADER_KEY_DAILY;
            $display_date = Carbon::parse($exec_search_date)->format('Y年n月');
            $next_result_date = Carbon::parse($exec_search_date)->addMonth()->format('Y-n');
            $previous_result_date = Carbon::parse($exec_search_date)->subMonth()->format('Y-n');
            $start_of_heading = 1;
            $end_of_heading = Carbon::parse($exec_search_date)->endOfMonth()->format('d');
        }

        $result_total_data = [];            // 時間別、キャリア別に整理してテーブルに表示する配列
        $result_carrier_total_data = [];    // キャリア別の合計値配列で、テーブルの一番下に表示する
        foreach ($total_data as $value) {
            foreach (config('const.CARRIER_LIST') as $carrier) {
                if ($value['carrier'] === $carrier) {
                    $total_receive = $value['total_receive']; // 着弾数
                    if ((int)$spam_flag === config("const.receive_total.SPAM_FLAG_WITHOUT_ID")) {
                        // 「迷惑メール判定」項目で「含まない」を選択した場合、迷惑メール判定を含んでいない着弾数を使用
                        $total_receive = $value['total_receive_without_spam'];
                    }

                    // 時間帯ごとにキャリアの集計データを格納
                    if (empty($result_total_data[$value[$header_key]][$carrier])) {
                        $result_total_data[$value[$header_key]][$carrier]['total_send'] = $value['total_send'];
                        $result_total_data[$value[$header_key]][$carrier]['total_receive'] = $total_receive;
                    } else {
                        $result_total_data[$value[$header_key]][$carrier]['total_send'] += $value['total_send'];
                        $result_total_data[$value[$header_key]][$carrier]['total_receive'] += $total_receive;
                    }

                    // キャリア別に送信数と着弾数の合計を取得
                    if (empty($result_carrier_total_data[$carrier])) {
                        $result_carrier_total_data[$carrier]["total_send"] = $value['total_send'];
                        $result_carrier_total_data[$carrier]["total_receive"] = $total_receive;
                    } else {
                        $result_carrier_total_data[$carrier]["total_send"] += $value['total_send'];
                        $result_carrier_total_data[$carrier]["total_receive"] += $total_receive;
                    }
                }
            }
        }

        $digit_under_decimal = 1;   // 送信成功成功率の小数点以下桁数

        // データが無い部分には0を入れて表示
        for ($period = $start_of_heading; $period <= $end_of_heading; $period++) {
            foreach (config('const.CARRIER_LIST') as $carrier) {
                if (empty($result_total_data[$period][$carrier])) {
                    $result_total_data[$period][$carrier] = [
                        "total_receive" => 0,
                        "total_send" => 0,
                        "send_success_rate" => 0.0,
                    ];
                } else {
                    // 送信率の計算で分母が0にならないように確認
                    if ($result_total_data[$period][$carrier]['total_send']) {
                        $send_success_rate = $result_total_data[$period][$carrier]['total_receive']/$result_total_data[$period][$carrier]['total_send']*100;
                        $result_total_data[$period][$carrier]['send_success_rate'] = round($send_success_rate, $digit_under_decimal);
                    } else {
                        $result_total_data[$period][$carrier]['send_success_rate'] = 0.0;
                    }
                }
            }
        }

        // キャリアごとに合計の送信成功率を計算
        foreach (config('const.CARRIER_LIST') as $carrier) {
            if (!empty($result_carrier_total_data[$carrier])) {
                $result_carrier_total_data[$carrier]["send_success_rate"] = 0.0;
                // 0が送信成功率の計算で使われないように、送信数と着弾数をチェック
                if (empty($result_carrier_total_data[$carrier]["total_receive"])) {
                    $result_carrier_total_data[$carrier]["total_receive"] = 0;
                }
                if (empty($result_carrier_total_data[$carrier]["total_send"])) {
                    $result_carrier_total_data[$carrier]["total_send"] = 0;
                }
                if ($result_carrier_total_data[$carrier]["total_receive"] && $result_carrier_total_data[$carrier]["total_send"]) {
                    $send_success_rate = ($result_carrier_total_data[$carrier]["total_receive"] / $result_carrier_total_data[$carrier]["total_send"]) * 100;
                    // 送信成功率を求める
                    $result_carrier_total_data[$carrier]["send_success_rate"] = round($send_success_rate, $digit_under_decimal);
                }
            } else {
                // データが無い場合は0を入れて表示
                $result_carrier_total_data[$carrier] = [
                    "total_receive" => 0,
                    "total_send" => 0,
                    "send_success_rate" => 0.0,
                ];
            }
        }

        $carrier_list = config('const.CARRIER_LIST');

        // 登録済みのFROMドメイングループリスト取得
        $from_domain_group_list = $this->D_FromDomainGroup_repository->getAll($client_code)->pluck('group_name', 'id');

        // 「迷惑メール判定」項目の選択肢データを取得
        $spam_flag_list = config("const.receive_total.SPAM_FLAG_RADIO_LIST");
        if (config("const.receive_total.SPAM_FLAG_DEFAULT_VALUE") === config("const.receive_total.SPAM_FLAG_WITHOUT_ID")) {
            // 「迷惑メール判定」項目の初期値を「含まない」に設定している場合、ラジオボタンの並び順を変更
            $spam_flag_list = array_reverse($spam_flag_list);
        }

        return view('receive_total.index', compact(
            'carrier_list',
            'search_type',
            'client_id',
            'search_date',
            'display_date',
            'result_total_data',
            'result_carrier_total_data',
            'start_of_heading',
            'end_of_heading',
            'next_result_date',
            'previous_result_date',
            'now_date',
            'from_domain_group_list',
            'from_domain_group',
            'from_domain',
            'client_code_data_sel',
            'client_code',
            'spam_flag',
            'spam_flag_list',
            'search_form_close_flag'
        ));
    }
}
