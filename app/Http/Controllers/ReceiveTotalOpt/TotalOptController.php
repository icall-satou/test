<?php

namespace App\Http\Controllers\ReceiveTotalOpt;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReceiveTotalOpt\TotalOptRequest;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;
use App\Repositories\filter\SendCountRepository;
use App\Repositories\filter\OptSettingRepositoryInterface;
use App\Repositories\opt_Api\OptSpoolRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TotalOptController extends Controller
{
    protected $M_ClientCode_repository;
    protected $SendCount_repository;
    protected $OptSetting_repository;
    protected $OptSpool_repository;

    const SEARCH_TYPE_BY_TIME = "by_time";          // 時間別指定検索
    const SEARCH_TYPE_DAILY = "daily";              // 日別指定検索
    const START_TIME = 0;                           // 時刻の始まりの値(時)
    const END_TIME = 23;                            // 時刻の終わりの値(時)
    const REGEXP_LEFT_PADDING_ZERO = "/0[0-9]/";    // 2桁目が0埋めされている値をチェックする正規表現

    public function __construct(
        M_ClientCodeRepositoryInterface $M_ClientCode_repository,
        SendCountRepository $SendCountRepository,
        OptSettingRepositoryInterface $OptSetting_repository,
        OptSpoolRepositoryInterface $OptSpool_repository
    ) {
        $this->M_ClientCode_repository = $M_ClientCode_repository;
        $this->SendCount_repository = $SendCountRepository;
        $this->OptSetting_repository = $OptSetting_repository;
        $this->OptSpool_repository = $OptSpool_repository;
    }

    // 「配信集計」画面アクセス、検索時処理
    public function index(TotalOptRequest $request)
    {
        // 集計取得処理で各送信数や表示データを格納する配列
        $carrier_collection = collect(config('const.CARRIER_LIST'));  // キャリアリストのコレクション
        $aggregate_data = [];               // 時間帯/キャリアごとの集計データ
        $total_daily = 0;                   // 直近24時間前までの送信数の合計データ
        $time_total_data = [];              // 時間や日別の送信数の合計データ
        $carrier_total_data = [];           // キャリアごとの送信数の合計データ
        $all_total_data = 0;               // 全送信数の合計データ

        // 配信集計画面で使用する値
        $display_date = "";                 // 着弾集計画面の、検索フォーム下に表示する検索日
        $next_result_date = "";             // 「1日後」・「来月」ボタンの検索で使用する検索日
        $previous_result_date = "";         // 「1日前」・「先月」ボタンの検索で使用する検索日
        $start_of_heading = null;           // 一番左端の列の始まりの値（0時、または月初）
        $end_of_heading = null;             // 一番左端の列の終わりの値（23時、または月末）

        // 集計取得処理で使用する値
        $exec_search_date = "";             // 集計データ取得で使用する検索日

        $user = Auth::user();
        $client_id = $user->client_id;              // 顧客id
        $search_type = self::SEARCH_TYPE_BY_TIME;   // 検索タイプ(デフォルトで時間別を指定する)
        $search_date = "";                          // 検索日
        $client_code = $request->client_code;       // 顧客コード
        $send_type = (int)$request->send_type ?? 0;      // 配信種別

        // 直近24時間前までの送信数取得処理で使用する値
        $exec_date = date("Ymd");
        $exec_before_date = date("Ymd", strtotime("-1 day"));

        // 顧客コード一覧データを取得
        $client_code_data_sel = $this->M_ClientCode_repository->makeClientCodeSel($client_id, config('const.USE_OPTPLUS_COLUMN_NAME'));

        $search_form_close_flag = false;            // 検索フォームを折り畳むかのフラグ(falseで開く)

        try {
            // 顧客に応じた配信設定を取得
            $opt_setting = $this->OptSetting_repository->getOptSetting($client_code);
            // 最大送信数を取得
            $max_send_count = $opt_setting['max_send'];
            // 直近24時間 or 1日単位かのチェックフラグ true: 直近24時間 false: 1日単位
            $last_day_send_type = $opt_setting['last_day_send_type'];

            // 現在のスプール合計数を取得
            $spool_data = $this->OptSpool_repository->getSendmailcmdCarrierCount($client_code);
            if (!is_array($spool_data)) {
                // apiリクエストに失敗した場合
                throw new \Exception('APIリクエストに失敗しました');
            }
            $spool_total = array_sum($spool_data ?? []);
        } catch (\Exception $e) {
            session()->flash('fatal_error', true);
        }

        // ミドルウェアでエラーが発生した場合
        // 管理コードチェック・MongoDB接続設定のエラー
        if (session()->has('fatal_error')) {
            // 他顧客のデータを閲覧しようとしている場合はエラートースト
            return view('receive_total_opt.index')
                ->withErrors(['errors' => '情報の取得に失敗しました。'])
                ->with('search_type', self::SEARCH_TYPE_BY_TIME)
                ->with('send_type', 0)
                ->with('search_date', Carbon::now()->format('Y-m-d'))
                ->with('display_date', Carbon::now()->format('Y年m月j日'))
                ->with('aggregate_data', [])
                ->with('total_daily', 0)
                ->with('max_send_count', 0)
                ->with('last_day_send_type', true)
                ->with('progress_rate', 0)
                ->with('spool_total', 0)
                ->with('time_total_data', [])
                ->with('carrier_total_data', [])
                ->with('start_of_heading', self::START_TIME)
                ->with('end_of_heading', self::END_TIME)
                ->with('client_code_data_sel', $client_code_data_sel)
                ->with('client_code', $client_code)
                ->with('before_date_label', date("Y-m-d H:i:s", strtotime("-1 day")))
                ->with('now_date_label', date("Y-m-d H:i:s"))
                ->with('search_form_close_flag', $search_form_close_flag);
        }

        $method = $request->method();
        // 初回アクセス・ページ移動
        if ($method == "GET") {
            // ボタンで条件を変更して集計結果を確認
            if (!empty($request->search_type)) {
                // セッションから検索条件を取得
                $session = $request->session()->get('receive_total_opt_search');
                if (!empty($session)) {
                    //検索フォームを折り畳むかのフラグ(trueで畳む)
                    $search_form_close_flag = true;

                    $send_type = $session['send_type'];
                }

                // クエリパラメータの値を取得
                $search_type = $request->search_type;
                $search_date = $request->search_date;

                // セッションに検索条件を保存
                $request->session()->put('receive_total_opt_search', [
                    'send_type' => $send_type,
                    'search_type' => $search_type,
                    'search_date' => $search_date,
                ]);
            } elseif (!empty($request->change_client_code)) {
                // 顧客コードを変更した場合、セッションから検索条件を取得
                $session = $request->session()->get('receive_total_opt_search');
                if (!empty($session)) {
                    $send_type = $session['send_type'];
                    $search_type = $session['search_type'];
                    $search_date = $session['search_date'];
                }
            } else {
                // 初回アクセス
                $request->session()->forget('receive_total_opt_search');

                // セッションに検索条件を保存
                $request->session()->put('receive_total_opt_search', [
                    'send_type' => $send_type,
                    'search_type' => $search_type,
                    'search_date' => $search_date,
                ]);
            }
            // 検索
        } elseif ($method == "POST") {
            //検索フォームを折り畳むかのフラグ(trueで畳む)
            $search_form_close_flag = true;

            // フォームから検索条件を取得
            $send_type = (int)$request->send_type;                    // 配信種別
            $search_type = $request->search_type;               // 検索タイプ
            $search_date = $request->search_date;               // 検索日

            // セッションに検索条件を保存
            $request->session()->put('receive_total_opt_search', [
                'send_type' => $send_type,
                'search_type' => $search_type,
                'search_date' => $search_date,
            ]);
        }

        // 検索日の指定が無い場合、今日の日付を検索条件にしてデータを表示する
        $now_date = Carbon::now();
        if (!$search_date) {
            $search_date = $now_date;
        }

        // 以下、検索タイプ（時間別 or 日別）に応じて表示データを取得
        if ($search_type === self::SEARCH_TYPE_BY_TIME) {
            // 時間別の場合
            $display_date = Carbon::parse($search_date)->format('Y年m月j日');
            $now_date = Carbon::parse($now_date)->format('Y-m-d');
            $next_result_date = Carbon::parse($search_date)->addDay()->format('Y-m-d');
            $previous_result_date = Carbon::parse($search_date)->subDay()->format('Y-m-d');
            $exec_search_date = Carbon::parse($search_date)->format('Ymd');
            $start_of_heading = self::START_TIME;
            $end_of_heading = self::END_TIME;

            // 時間別の通常回線の送信数を取得
            if ($send_type === config('const.receive_total_opt.SEND_TYPE_ALL') || $send_type === config('const.receive_total_opt.SEND_TYPE_NORMAL')) {
                $normal_send_data_result = $this->SendCount_repository->getHourlyCarrierCount($exec_search_date, $client_id, $client_code, config('const.receive_total_opt.VIP_SEND_TYPE.NORMAL'));
            }

            // 時間別の専用回線の送信数を取得
            if ($send_type === config('const.receive_total_opt.SEND_TYPE_ALL') || $send_type === config('const.receive_total_opt.SEND_TYPE_VIP')) {
                $ses_send_data_result = $this->SendCount_repository->getHourlyCarrierCount($exec_search_date, $client_id, $client_code, config('const.receive_total_opt.VIP_SEND_TYPE.VIP'));
            }
        } elseif ($search_type === self::SEARCH_TYPE_DAILY) {
            // 日別の場合
            $display_date = Carbon::parse($search_date)->format('Y年m月');
            $now_date = Carbon::parse($now_date)->format('Y-m');
            $next_result_date = Carbon::parse($search_date)->addMonth()->format('Y-m');
            $previous_result_date = Carbon::parse($search_date)->subMonth()->format('Y-m');
            $exec_search_date = Carbon::parse($search_date)->format('Ym01');
            $start_of_heading = 1;
            $end_of_heading = Carbon::parse($search_date)->endOfMonth()->format('d');

            // 日別の通常回線の送信数を取得
            if ($send_type === config('const.receive_total_opt.SEND_TYPE_ALL') || $send_type === config('const.receive_total_opt.SEND_TYPE_NORMAL')) {
                $normal_send_data_result = $this->SendCount_repository->getDailyCarrierCount($exec_search_date, $client_id, $client_code, config('const.receive_total_opt.VIP_SEND_TYPE.NORMAL'));
            }

            // 日別の専用回線の送信数を取得
            if ($send_type === config('const.receive_total_opt.SEND_TYPE_ALL') || $send_type === config('const.receive_total_opt.SEND_TYPE_VIP')) {
                $ses_send_data_result = $this->SendCount_repository->getDailyCarrierCount($exec_search_date, $client_id, $client_code, config('const.receive_total_opt.VIP_SEND_TYPE.VIP'));
            }
        }


        // 管理画面表示用の日付情報を取得
        $before_date_label = date("Y-m-d H:i:s", strtotime("-1 day"));
        $now_date_label = date("Y-m-d H:i:s");

        if ($send_type === config('const.receive_total_opt.SEND_TYPE_NORMAL')) {
            // 各時間ごと、キャリアごとの送信数
            $aggregate_data = $normal_send_data_result;

            // 合計の位置に表示するキャリアのデータ
            [$time_total_data, $carrier_total_data] = $this->formatTotalData($normal_send_data_result, $start_of_heading, $end_of_heading);

            // 全送信数の合計データを格納
            $all_total_data = array_sum($carrier_total_data);
        } elseif ($send_type === config('const.receive_total_opt.SEND_TYPE_VIP')) {
            // 各時間ごと、キャリアごとの送信数
            $aggregate_data = $ses_send_data_result;

            // 合計の位置に表示するキャリアのデータ
            [$time_total_data, $carrier_total_data] = $this->formatTotalData($ses_send_data_result, $start_of_heading, $end_of_heading);

            // 全送信数の合計データを格納
            $all_total_data = array_sum($carrier_total_data);
        } else {
            // 「全て」の場合
            // 合計で表示するデータの整形
            [$normal_time, $normal_carrier] = $this->formatTotalData($normal_send_data_result, $start_of_heading, $end_of_heading);
            [$ses_time, $ses_carrier] = $this->formatTotalData($ses_send_data_result, $start_of_heading, $end_of_heading);

            for ($time = $start_of_heading; $time <= $end_of_heading; $time++) {
                // 各時間帯の送信数の合計データを格納
                $time_total_data[$time] = $normal_time[$time] + $ses_time[$time];

                // 各時間帯のキャリアごとの送信数データ
                foreach ($carrier_collection as $carrier) {
                    $aggregate_data[$time][$carrier] = ($normal_send_data_result[$time][$carrier] ?? 0) + ($ses_send_data_result[$time][$carrier] ?? 0);
                }
            }

            // 各キャリアの送信数の合計データを格納
            foreach ($carrier_collection as $carrier) {
                $carrier_total_data[$carrier] = $normal_carrier[$carrier] + ($ses_carrier[$carrier] ?? 0);
            }

            // 全送信数の合計データを格納
            $all_total_data = array_sum($carrier_total_data);
        }

        // 累計送信数を取得（通常配信はOPT+処理で通数上限チェックを行っていないためコメントアウト）
        if (!$last_day_send_type) {
            // 1日単位の送信数を取得
            //$normal_daily_data = $this->SendCount_repository->getDailyCarrierCount(Carbon::now()->format('Ymd'), $client_id, $client_code, config('const.receive_total_opt.VIP_SEND_TYPE.NORMAL'));
            $ses_daily_data = $this->SendCount_repository->getHourlyCarrierCount(Carbon::now()->format('Ymd'), $client_id, $client_code, config('const.receive_total_opt.VIP_SEND_TYPE.VIP'));

            $total_daily = array_map(function ($value) { // ネストした配列の値を合計
                return array_sum($value);
            }, $ses_daily_data);
            $total_daily = array_sum($total_daily);
        } else {
            // 直近24時間前までの送信数を取得
            //$normal_daily_data = $this->SendCount_repository->aggregateDailyData($client_id, $client_code, config('const.receive_total_opt.VIP_SEND_TYPE.NORMAL'));
            $total_daily = $this->SendCount_repository->aggregateDailyData($client_id, $client_code, config('const.receive_total_opt.VIP_SEND_TYPE.VIP'));
        }

        // 送信進捗率を計算
        $decimal_point = 2; // 小数点以下の桁数
        $progress_rate = 0; // 送信進捗率
        if ($max_send_count !== 0 && $total_daily !== 0) {
            $progress_rate = round($total_daily / $max_send_count * 100, $decimal_point);
        }

        return view('receive_total_opt.index', compact(
            'search_type',
            'send_type',
            'search_date',
            'display_date',
            'aggregate_data',
            'total_daily',
            'max_send_count',
            'last_day_send_type',
            'progress_rate',
            'spool_total',
            'time_total_data',
            'carrier_total_data',
            'all_total_data',
            'start_of_heading',
            'end_of_heading',
            'next_result_date',
            'previous_result_date',
            'now_date',
            'client_code_data_sel',
            'client_code',
            'before_date_label',
            'now_date_label',
            'search_form_close_flag'
        ));
    }

    /**
     * 時間帯ごとの合計、キャリアごとの合計データに整形
     * @param array $aggregate_data
     * @param int $start_time
     * @param int $end_time
     * @return array
     */
    public function formatTotalData($aggregate_data, $start_time, $end_time)
    {
        $carrier_collection = collect(config('const.CARRIER_LIST'));  // キャリアのリスト
        $time_total_data = [];              // 時間ごとの送信数の合計データ
        $carrier_total_data = [];           // キャリアごとの送信数の合計データ

        for ($time = $start_time; $time <= $end_time; $time++) {
            $count = 0;
            foreach ($carrier_collection as $carrier) {
                // 時間帯ごとの送信数の合計データを格納
                $count += $aggregate_data[$time][$carrier] ?? 0;

                // キャリアごとの送信数の合計データを格納
                if (!isset($carrier_total_data[$carrier])) {
                    $carrier_total_data[$carrier] = 0;
                }
                $carrier_total_data[$carrier] += $aggregate_data[$time][$carrier] ?? 0;
            }
            $time_total_data[$time] = $count;
        }

        return [$time_total_data, $carrier_total_data];
    }
}
