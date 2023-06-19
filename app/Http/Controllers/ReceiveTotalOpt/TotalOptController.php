<?php

namespace App\Http\Controllers\ReceiveTotalOpt;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReceiveTotalOpt\TotalOptRequest;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;
use App\Repositories\filter\SesSendCountRepositoryInterface;
use App\Repositories\filter\NormalSendCountRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TotalOptController extends Controller
{
    protected $M_ClientCode_repository;
    protected $SesSendCount_repository;
    protected $NormalSendCount_repository;

    const SEARCH_TYPE_BY_TIME = "by_time";          // 時間別指定検索
    const SEARCH_TYPE_DAILY = "daily";              // 日別指定検索
    const START_TIME = 0;                           // 時刻の始まりの値(時)
    const END_TIME = 23;                            // 時刻の終わりの値(時)
    const REGEXP_LEFT_PADDING_ZERO = "/0[0-9]/";    // 2桁目が0埋めされている値をチェックする正規表現

    public function __construct(
        M_ClientCodeRepositoryInterface $M_ClientCode_repository,
        NormalSendCountRepositoryInterface $NormalSendCount_repository,
        SesSendCountRepositoryInterface $SesSendCount_repository
    )
    {
        $this->M_ClientCode_repository = $M_ClientCode_repository;
        $this->SesSendCount_repository = $SesSendCount_repository;
        $this->NormalSendCount_repository = $NormalSendCount_repository;
    }

    // 「配信集計」画面アクセス、検索時処理
    public function index(TotalOptRequest $request)
    {
        // 集計取得処理で各送信数や表示データを格納する配列
        $normal_send_data = [];             // 通常回線送信数
        $ses_send_data = [];                // 専用回線送信数
        $view_tbody_send_data = [];         // 配信集計画面に表示するデータ
        $view_tfoot_send_total_data = [];   // 各項目の合計データ

        // 配信集計画面で使用する値
        $display_date = "";                 // 着弾集計画面の、検索フォーム下に表示する検索日
        $next_result_date = "";             // 「1日後」・「来月」ボタンの検索で使用する検索日
        $previous_result_date = "";         // 「1日前」・「先月」ボタンの検索で使用する検索日
        $start_of_heading = null;           // 一番左端の列の始まりの値（0時、または月初）
        $end_of_heading = null;             // 一番左端の列の終わりの値（23時、または月末）

        // 集計取得処理で使用する値
        $exec_search_date = "";             // 集計データ取得で使用する検索日
        $substr_secondary_argument = -2;    // substrで末尾2文字を取得する際に使用する第二引数
        $substr_delete_first_str = 1;       // substrで始めの1文字を削除する際に指定する値

        $user = Auth::user();
        $client_id = $user->client_id;              // 顧客id
        $search_type = self::SEARCH_TYPE_BY_TIME;   // 検索タイプ(デフォルトで時間別を指定する)
        $search_date = "";                          // 検索日
        $client_code = $request->client_code;       // 顧客コード

        // 直近24時間前までの送信数取得処理で使用する値
        $ses_last_day_send_num = 0;
        $exec_date = date("Ymd");
        $exec_before_date = date("Ymd",strtotime("-1 day"));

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
            $display_date = Carbon::parse($search_date)->format('Y年m日j日');
            $now_date = Carbon::parse($now_date)->format('Y-m-d');
            $next_result_date = Carbon::parse($search_date)->addDay()->format('Y-m-d');
            $previous_result_date = Carbon::parse($search_date)->subDay()->format('Y-m-d');
            $exec_search_date = Carbon::parse($search_date)->format('Ymd');
            $start_of_heading = self::START_TIME;
            $end_of_heading = self::END_TIME;

            // 1時間ごとの通常リレー送信数を求める
            $normal_send_data_result = $this->NormalSendCount_repository->getHourlyNormalSendCount($exec_search_date, $client_id, $client_code);
            foreach ($normal_send_data_result as $value) {
                // 時刻を取得（$value->send_count_dateには2022110810など、年月日時の形で値が格納されている）
                $time = substr($value->send_count_date, $substr_secondary_argument);
                if (preg_match(self::REGEXP_LEFT_PADDING_ZERO, $time)) {
                    $time = substr($time, $substr_delete_first_str);
                }
                $normal_send_count = 1;     // 送信数

                if (!empty($normal_send_data[$time])) {
                    // 時間ごとに送信数を加算
                    $normal_send_count += $normal_send_data[$time];
                }
                $normal_send_data[$time] = $normal_send_count;
            }

            // 1時間ごとの専用回線送信数を求める
            $ses_send_data_result = $this->SesSendCount_repository->getHourlySesSendCount($exec_search_date, $client_id, $client_code);
            foreach ($ses_send_data_result as $value) {
                // 時刻を取得
                $time = substr($value->send_count_date, $substr_secondary_argument);
                if (preg_match(self::REGEXP_LEFT_PADDING_ZERO, $time)) {
                    $time = substr($time, $substr_delete_first_str);
                }
                $ses_send_count = 1;   // 送信数

                if (!empty($ses_send_data[$time])) {
                    // 時間ごとに送信数を加算
                    $ses_send_count += $ses_send_data[$time];
                }
                $ses_send_data[$time] = $ses_send_count;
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

            // 1日ごとの通常回線送信数を求める
            $normal_send_data_result = $this->NormalSendCount_repository->getDailyNormalSendCount($exec_search_date, $client_id, $client_code);
            foreach ($normal_send_data_result as $value) {
                foreach ($value as $detail) {
                    $day = substr($detail->send_count_date, $substr_secondary_argument);
                    if (preg_match(self::REGEXP_LEFT_PADDING_ZERO, $day)) {
                        $day = substr($day, $substr_delete_first_str);
                    }
                    $normal_send_count = 1;

                    if (!empty($normal_send_data[$day])) {
                        $normal_send_count += $normal_send_data[$day];
                    }
                    $normal_send_data[$day] = $normal_send_count;
                }
            }

            // 1日ごとの専用回線送信数を求める
            $ses_send_data_result = $this->SesSendCount_repository->getDailySesSendCount($exec_search_date, $client_id, $client_code);
            foreach ($ses_send_data_result as $value) {
                $day = substr($value->ses_id, $substr_secondary_argument);
                if (preg_match(self::REGEXP_LEFT_PADDING_ZERO, $day)) {
                    $day = substr($day, $substr_delete_first_str);
                }
                $ses_send_count = $value->send_count;

                if (!empty($ses_send_data[$day])) {
                    $ses_send_count += $ses_send_data[$day];
                }
                $ses_send_data[$day] = $ses_send_count;
            }
        }
        
        // 直近24時間前までの送信数を取得
        $ses_send_last_before_day_data = $this->SesSendCount_repository->getLastDaySendNumCount($exec_before_date, $client_id, $client_code);
        foreach ($ses_send_last_before_day_data as $value) {
            if (isset($value->last_day_send_num)) {
                $ses_last_day_send_num += $value->last_day_send_num;   // 送信数
            }
        }
        $ses_send_last_day_data = $this->SesSendCount_repository->getLastDaySendNumCount($exec_date, $client_id, $client_code);
        foreach ($ses_send_last_day_data as $value) {
            if (isset($value->last_day_send_num)) {
                $ses_last_day_send_num += $value->last_day_send_num;   // 送信数
            }
        }
        
        // 管理画面表示用の日付情報を取得
        $before_date_label =date("Y-m-d H:i:s",strtotime("-1 day"));
        $now_date_label =date("Y-m-d H:i:s");
        

        // 各項目ごとの合計値を格納する配列（検索結果テーブルの1番下の合計の行に表示するデータ）
        $total_ses_send_count = 0;      // 専用回線の送信数合計
        $total_normal_send_count = 0;   // 通常リレーの送信数合計
        $total_all_send_count = 0;      // 全送信数合計

        // 集計結果から総送信数と各項目ごとの合計値を求め、配信集計画面に表示するデータに整形する
        for ($period = $start_of_heading; $period <= $end_of_heading; $period++) {
            // データが無い時間帯（日）には0が表示されるように設定
            $ses_send_count = 0;        // $period時(日)の専用回線送信数
            $normal_send_count = 0;     // $period時(日)の通常リレー送信数
            $total_send_count = 0;      // $period時(日)の総送信数

            if (!empty($ses_send_data[$period])) {
                $ses_send_count = $ses_send_data[$period];
                $total_ses_send_count += $ses_send_count;
            }
            if (!empty($normal_send_data[$period])) {
                $normal_send_count = $normal_send_data[$period];
                $total_normal_send_count += $normal_send_count;
            }
            $total_send_count = $ses_send_count + $normal_send_count;
            $total_all_send_count += $total_send_count;

            // 時間(日)ごとに表示データを格納
            $view_tbody_send_data[$period] = array(
                'ses_send_count' => $ses_send_count
                , 'normal_send_count' => $normal_send_count
                , 'total_send_count' => $total_send_count
            );
        }

        // 各項目の送信数の合計データを格納
        $view_tfoot_send_total_data = array(
            'ses_send_count' => $total_ses_send_count
            , 'normal_send_count' => $total_normal_send_count
            , 'total_send_count' => $total_all_send_count
        );

        return view('receive_total_opt.index', compact(
            'search_type',
            'search_date',
            'display_date',
            'view_tbody_send_data',
            'view_tfoot_send_total_data',
            'start_of_heading',
            'end_of_heading',
            'next_result_date',
            'previous_result_date',
            'now_date',
            'client_code_data_sel',
            'client_code',
            'ses_last_day_send_num',
            'before_date_label',
            'now_date_label'
        ));
    }
}
