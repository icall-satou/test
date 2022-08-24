<?php

namespace App\Http\Controllers\ReceiveTotal;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReceiveTotal\TotalRequest;
use App\Repositories\iPAX_SELECT\L_TotalMailByTimeRepositoryInterface;
use App\Repositories\iPAX_SELECT\L_TotalMailDailyRepositoryInterface;

use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TotalController extends Controller
{
    protected $L_TotalMailByTime_repository;
    protected $L_TotalMailDaily_repository;

    //クラス定数
    const SEARCH_TYPE_BY_TIME = "by_time";      // 時間別指定
    const SEARCH_TYPE_DAILY = "daily";          // 日別指定

    const HEADER_KEY_BY_TIME = "time_period";   // 時間別集計データの時間帯のキー
    const HEADER_KEY_DAILY = "day_period";      // 日別集計データの日にちのキー

    public function __construct(
        L_TotalMailDailyRepositoryInterface $L_TotalMailDaily_repository,
        L_TotalMailByTimeRepositoryInterface $L_TotalMailByTime_repository
    )
    {
        $this->L_TotalMailDaily_repository = $L_TotalMailDaily_repository;
        $this->L_TotalMailByTime_repository = $L_TotalMailByTime_repository;
    }

    public function index(TotalRequest $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;  // 顧客id

        //検索フォームで入力した条件
        $search_type = self::SEARCH_TYPE_BY_TIME;   // 検索タイプ(デフォルトで時間別を指定する)
        $search_date = "";                          // 検索日

        $method = $request->method();
        // 初回アクセス・ページ移動
        if ($method == "GET") {
            // ボタンで条件を変更して集計結果を確認している場合
            if (!empty($request->search_type)) {
                $search_type = $request->search_type;
                if ($search_type === self::SEARCH_TYPE_BY_TIME) {
                    $search_date = Carbon::parse($request->search_date)->format('Y-m-d');
                } elseif ($search_type === self::SEARCH_TYPE_DAILY) {
                    $search_date = Carbon::parse($request->search_date)->format('Y-m');
                }
            // 初回アクセス
            } else {
                $request->session()->forget('receive_total_search');
                // セッションに検索条件を保存
                $request ->session()->put('receive_total_search', [
                    'search_type' => $search_type,
                    'search_date' => $search_date,
                ]);
            }
        // 検索
        } elseif ($method == "POST") {
            // フォームから検索条件を取得
            $search_type = $request->search_type;   // 検索タイプ
            $search_date = $request->search_date;   // 検索日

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
                'search_type' => $search_type,
                'search_date' => $search_date,
            ]);
        }

        // 検索日の指定が無い場合、今日の日付を検索条件にしてデータを表示する
        $exec_search_date = "";
        if (!$search_date) {
            $exec_search_date = date("Y-m-d");
        } else {
            $exec_search_date = $search_date;
        }

        $total_data = [];
        $header_key = "";
        if ($search_type === self::SEARCH_TYPE_BY_TIME) {
            // 時間別の場合、時間別着弾集計データを取得
            $total_data = $this->L_TotalMailByTime_repository->getTotalMailByTime($exec_search_date, $client_id);
            $header_key = self::HEADER_KEY_BY_TIME;
        } elseif ($search_type === self::SEARCH_TYPE_DAILY) {
            // 日別の場合、日別着弾集計データを取得
            $total_data = $this->L_TotalMailDaily_repository->getTotalMailDaily($exec_search_date, $client_id);
            $header_key = self::HEADER_KEY_DAILY;
        }

        $result_total_data = [];            // 時間別、キャリア別に整理してテーブルに表示する配列
        $result_carrier_total_data = [];    // キャリア別の合計値配列で、テーブルの一番下に表示する
        foreach ($total_data as $value) {
            foreach (config('const.CARRIER_LIST') as $carrier) {
                if ($value['carrier'] === $carrier) {
                    // 集計データに重複があった場合、合計の計算に含めないようにする
                    if (empty($result_total_data[$value[$header_key]][$carrier])) {
                        // 時間帯ごとにキャリアの集計データを格納
                        $result_total_data[$value[$header_key]][$carrier] = $value;

                        // キャリア別に送信数と着弾数の合計を取得
                        if (empty($result_carrier_total_data[$carrier])) {
                            $result_carrier_total_data[$carrier]["total_send"] = $value['total_send'];
                            $result_carrier_total_data[$carrier]["total_receive"] = $value['total_receive'];
                        } else {
                            $result_carrier_total_data[$carrier]["total_send"] += $value['total_send'];
                            $result_carrier_total_data[$carrier]["total_receive"] += $value['total_receive'];
                        }
                    }
                }
            }
        }

        // キャリアごとに合計の送信成功率を計算
        foreach (config('const.CARRIER_LIST') as $carrier) {
            if (!empty($result_carrier_total_data[$carrier])) {
                $result_carrier_total_data[$carrier]["send_success_rate"] = 0;
                // 0が送信成功率の計算で使われないように、送信数と着弾数をチェック
                if (empty($result_carrier_total_data[$carrier]["total_receive"])) {
                    $result_carrier_total_data[$carrier]["total_receive"] = 0;
                }
                if (empty($result_carrier_total_data[$carrier]["total_send"])) {
                    $result_carrier_total_data[$carrier]["total_send"] = 0;
                }
                if ($result_carrier_total_data[$carrier]["total_receive"] && $result_carrier_total_data[$carrier]["total_send"]) {
                    $send_success_rate = ($result_carrier_total_data[$carrier]["total_receive"] / $result_carrier_total_data[$carrier]["total_send"]) * 100;
                    // 送信成功率は四捨五入して整数で表示
                    $result_carrier_total_data[$carrier]["send_success_rate"] = round($send_success_rate);
                }
            }
        }

        // 検索フォーム下に表示する検索日を求める
        $display_date = "";
        if ($search_type === self::SEARCH_TYPE_DAILY) {
            // 日別の場合
            $display_date = date('Y年n月', strtotime($exec_search_date));
        } else {
            // 時間別、又は初回アクセス時の場合
            $display_date = date('Y年n日j日', strtotime($exec_search_date));
        }

        $carrier_list = config('const.CARRIER_LIST');

        return view('receive_total.index', compact('carrier_list', 'search_type', 'client_id', 'search_date', 'display_date', 'result_total_data', 'result_carrier_total_data'));
    }
}
