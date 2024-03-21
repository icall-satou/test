<?php

namespace App\Http\Controllers\ReceiveTotalOpt;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReceiveTotalOpt\TotalOptRequest;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;
use App\Repositories\filter\SendCountRepository;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TotalOptController extends Controller
{
    protected $M_ClientCode_repository;
    protected $SendCount_repository;

    const SEARCH_TYPE_BY_TIME = "by_time";          // 時間別指定検索
    const SEARCH_TYPE_DAILY = "daily";              // 日別指定検索
    const START_TIME = 0;                           // 時刻の始まりの値(時)
    const END_TIME = 23;                            // 時刻の終わりの値(時)
    const REGEXP_LEFT_PADDING_ZERO = "/0[0-9]/";    // 2桁目が0埋めされている値をチェックする正規表現

    public function __construct(
        M_ClientCodeRepositoryInterface $M_ClientCode_repository,
        SendCountRepository $SendCountRepository
    ) {
        $this->M_ClientCode_repository = $M_ClientCode_repository;
        $this->SendCount_repository = $SendCountRepository;
    }

    // 「配信集計」画面アクセス、検索時処理
    public function index(TotalOptRequest $request)
    {
        // 集計取得処理で各送信数や表示データを格納する配列
        $normal_send_data = [];             // 通常回線送信数
        $ses_send_data = [];                // 専用回線送信数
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
        $send_type = $request->send_type ?? 0;      // 配信種別

        // 直近24時間前までの送信数取得処理で使用する値
        $exec_date = date("Ymd");
        $exec_before_date = date("Ymd", strtotime("-1 day"));


        // 顧客コード一覧データを取得
        $client_code_data_sel = $this->M_ClientCode_repository->makeClientCodeSel($client_id, config('const.USE_OPTPLUS_COLUMN_NAME'));
        if (!$client_code) {
            // アクセス時で顧客コードのプルダウンの選択がされていない場合、初めの選択肢を顧客コードの値として使用
            reset($client_code_data_sel);
            $client_code = key($client_code_data_sel);
        } elseif (!in_array($client_code, array_keys($client_code_data_sel))) {
            // 他顧客の配信集計データを閲覧しようとしている場合は403ページにリダイレクト
            abort(403);
        }

        //検索フォームで入力した条件、またはボタン（1日前、今日、1日後）の内容を取得
        if (!empty($request->search_type)) {
            $search_type = $request->search_type;
        }
        if (!empty($request->search_date)) {
            $search_date = $request->search_date;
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
            if (config('const.receive_total_opt.SEND_TYPE_SELECT_LIST')[$send_type] === '全て' || config('const.receive_total_opt.SEND_TYPE_SELECT_LIST')[$send_type] === '通常回線') {
                $normal_send_data = $this->SendCount_repository->getHourlyCarrierCount($exec_search_date, $client_id, $client_code, config('const.receive_total_opt.VIP_SEND_TYPE.NORMAL'));
                $normal_send_data_result = $this->formatCarrierData($normal_send_data);
            }

            // 時間別の専用回線の送信数を取得
            if (config('const.receive_total_opt.SEND_TYPE_SELECT_LIST')[$send_type] === '全て' || config('const.receive_total_opt.SEND_TYPE_SELECT_LIST')[$send_type] === '専用回線') {
                $ses_send_data = $this->SendCount_repository->getHourlyCarrierCount($exec_search_date, $client_id, $client_code, config('const.receive_total_opt.VIP_SEND_TYPE.VIP'));
                $ses_send_data_result = $this->formatCarrierData($ses_send_data);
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
            if (config('const.receive_total_opt.SEND_TYPE_SELECT_LIST')[$send_type] === '全て' || config('const.receive_total_opt.SEND_TYPE_SELECT_LIST')[$send_type] === '通常回線') {
                $normal_send_data = $this->SendCount_repository->getDailyCarrierCount($exec_search_date, $client_id, $client_code, config('const.receive_total_opt.VIP_SEND_TYPE.NORMAL'));
                $normal_send_data_result = $this->formatCarrierData($normal_send_data);
            }

            // 日別の専用回線の送信数を取得
            if (config('const.receive_total_opt.SEND_TYPE_SELECT_LIST')[$send_type] === '全て' || config('const.receive_total_opt.SEND_TYPE_SELECT_LIST')[$send_type] === '専用回線') {
                $ses_send_data = $this->SendCount_repository->getDailyCarrierCount($exec_search_date, $client_id, $client_code, config('const.receive_total_opt.VIP_SEND_TYPE.VIP'));
                $ses_send_data_result = $this->formatCarrierData($ses_send_data);
            }
        }


        // 管理画面表示用の日付情報を取得
        $before_date_label = date("Y-m-d H:i:s", strtotime("-1 day"));
        $now_date_label = date("Y-m-d H:i:s");

        if (config('const.receive_total_opt.SEND_TYPE_SELECT_LIST')[$send_type] === '通常回線') {
            // 各時間ごと、キャリアごとの送信数
            $aggregate_data = $normal_send_data_result;

            // 合計の位置に表示するキャリアのデータ
            [$time_total_data, $carrier_total_data] = $this->formatTotalData($normal_send_data_result, $start_of_heading, $end_of_heading);

            // 直近24時間前までの送信数を取得
            $total_daily = $this->SendCount_repository->aggregateDailyData($client_id, $client_code, config('const.receive_total_opt.VIP_SEND_TYPE.NORMAL'));

            // 全送信数の合計データを格納
            $all_total_data = array_sum($carrier_total_data);
        } elseif (config('const.receive_total_opt.SEND_TYPE_SELECT_LIST')[$send_type] === '専用回線') {
            // 各時間ごと、キャリアごとの送信数
            $aggregate_data = $ses_send_data_result;

            // 合計の位置に表示するキャリアのデータ
            [$time_total_data, $carrier_total_data] = $this->formatTotalData($ses_send_data_result, $start_of_heading, $end_of_heading);

            // 直近24時間前までの送信数を取得
            $total_daily = $this->SendCount_repository->aggregateDailyData($client_id, $client_code, config('const.receive_total_opt.VIP_SEND_TYPE.VIP'));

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

            // 直近24時間前までの送信数を取得
            $normal_daily_data = $this->SendCount_repository->aggregateDailyData($client_id, $client_code, config('const.receive_total_opt.VIP_SEND_TYPE.NORMAL'));
            $ses_daily_data = $this->SendCount_repository->aggregateDailyData($client_id, $client_code, config('const.receive_total_opt.VIP_SEND_TYPE.VIP'));

            $total_daily = $normal_daily_data + $ses_daily_data;

            // 全送信数の合計データを格納
            $all_total_data = array_sum($carrier_total_data);
        }

        return view('receive_total_opt.index', compact(
            'search_type',
            'send_type',
            'search_date',
            'display_date',
            'aggregate_data',
            'total_daily',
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
            'now_date_label'
        ));
    }


    /**
     * プラス管理画面で表示しないキャリアのデータを「other」にまとめる
     * @param array $carrier_data
     * @return array
     */
    public function formatCarrierData($carrier_data)
    {
        $carrier_collection = collect(config('const.CARRIER_LIST'));  // キャリアのリスト
        $formatted_data = [];

        // 表示キャリアに合わせてデータを整形
        if (is_array($carrier_data)) {
            foreach ($carrier_data as $day => $array) {
                foreach ($array as $carrier => $count) {
                    // キャリアリストに含まれるキャリアの場合
                    if ($carrier !== 'other' && $carrier_collection->contains($carrier)) {
                        $formatted_data[$day][$carrier] = $count;
                    } else {
                        // 表示しないキャリアは「other」にまとめる
                        if (!isset($formatted_data[$day]['other'])) {
                            $formatted_data[$day]['other'] = 0;
                        }
                        $formatted_data[$day]['other'] += $count;
                    }
                }
            }
        }

        return $formatted_data;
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
