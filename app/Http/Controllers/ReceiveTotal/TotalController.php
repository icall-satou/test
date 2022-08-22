<?php

namespace App\Http\Controllers\ReceiveTotal;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReceiveCheck\IndexRequest;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface;
use App\Repositories\iPAX_SELECT\L_ReplaceDomainRepositoryInterface;

use App\Repositories\iPAX_SELECT\L_TotalMailByTimeRepositoryInterface;
use App\Repositories\iPAX_SELECT\L_TotalMailDailyRepositoryInterface;

use App\Repositories\iPAX_SELECT\L_CheckmailSendRepositoryInterface;    // 後で消す

use App\Models\iPAX_SELECT\L_TotalMailByTime;
use App\Models\iPAX_SELECT\L_TotalMailDaily;
use App\Models\iPAX_SELECT\L_ReplaceDomain; // ← 後で消すよ
use App\Models\iPAX_SELECT\L_CheckmailSend; // ← これも
use App\Models\iPAX_Client_Manage\M_ClientCode; // ←これも後で消すよ

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TotalController extends Controller
{
    protected $M_Client_repository;
    protected $L_ReplaceDomain_repository;
    protected $L_CheckmailSend_repository; //後で消す
    protected $L_TotalMailByTime_repository;
    protected $L_TotalMailDaily_repository;

    //クラス定数
    const SEARCH_TYPE_BY_TIME = "by_time";  // 時間別指定
    const SEARCH_TYPE_DAILY = "daily";      // 日別指定

    public function __construct(
        M_ClientRepositoryInterface $M_Client_repository,
        L_ReplaceDomainRepositoryInterface $L_ReplaceDomain_repository,
        L_CheckmailSendRepositoryInterface $L_CheckmailSend_repository,// 後で消す
        L_TotalMailDailyRepositoryInterface $L_TotalMailDaily_repository,
        L_TotalMailByTimeRepositoryInterface $L_TotalMailByTime_repository
    )
    {
        $this->M_Client_repository = $M_Client_repository;
        $this->L_ReplaceDomain_repository = $L_ReplaceDomain_repository;
        $this->L_CheckmailSend_repository = $L_CheckmailSend_repository; // 後で消す
        $this->L_TotalMailDaily_repository = $L_TotalMailDaily_repository;
        $this->L_TotalMailByTime_repository = $L_TotalMailByTime_repository;
    }

    public function index(IndexRequest $request) {
        $user = Auth::user();
        $client_id = $user->client_id;  // 顧客id

        //検索フォームで入力した条件
        $carrier = "";
        $search_type = self::SEARCH_TYPE_BY_TIME;   // デフォルトで時間別を指定
        $search_date = "";

        $method = $request->method();
        // 初回アクセス・ページ移動
        if ($method == "GET") {
            $search_date = $request->search_date;
            if (!empty($request->search_type)) {
                echo "ボタン移動";
                echo $request->search_type;
                echo "<br>";
                echo $request->search_date;
            }

            if (!empty($request->search_type)) {
                echo "ボタン移動";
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
                $request ->session()->put('receive_total_search',[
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
            $request ->session()->put('receive_total_search',[
                'search_type' => $search_type,
                'search_date' => $search_date,
            ]);
        }

        // 顧客コード取得
        $client_code_list = $this->M_Client_repository->getClientCodeList($client_id)->pluck('client_code')->toArray();
        $carrier_list = config('const.CARRIER_LIST');

        if (!$search_date) {
            // 検索日時が無い場合は一旦今日の日付入れておくか…
            $search_date_sql = date("Y-m-d");
        } else {
            $search_date_sql = $search_date;
        }

        $total_data = [];
        if ($search_type === self::SEARCH_TYPE_BY_TIME) {
            // 時間別の場合
            $total_data = $this->L_TotalMailByTime_repository->getTotalMailByTime($search_date_sql, $client_id);
            $header_key = "time_period";
        } elseif ($search_type === self::SEARCH_TYPE_DAILY) {
            // 日別の場合
            echo $search_date_sql;
            $total_data = $this->L_TotalMailDaily_repository->getTotalMailDaily($search_date_sql, $client_id);
            $header_key = "day_period";
        }

        $result_total_data = [];            // 時間別、キャリア別に整理する配列
        $result_carrier_total_data = [];    // キャリア別の合計値配列
        // データを整理する
        foreach ($total_data as $value) {
            foreach (config('const.CARRIER_LIST') as $carrier) {
                if ($value['carrier'] === $carrier) {
                    $result_total_data[$value[$header_key]][$carrier] = $value;

                    // キャリア別に送信数と受信数の合計を取得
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

        // 送信成功率を計算
        foreach (config('const.CARRIER_LIST') as $carrier) {
            if (!empty($result_carrier_total_data[$carrier])) {
                $send_success_rate = ($result_carrier_total_data[$carrier]["total_receive"] / $result_carrier_total_data[$carrier]["total_send"]) * 100;
                $result_carrier_total_data[$carrier]["send_success_rate"] = number_format(round($send_success_rate, 2), 2);
            }
        }


        // 検索日を渡す
        if ($search_type === self::SEARCH_TYPE_DAILY) {
            $date = date('Y年n月', strtotime($search_date_sql));
        } else {
            $date = date('Y年n日j日', strtotime($search_date_sql));
        }


        return view('receive_total.index', compact('carrier_list', 'search_type', 'carrier', 'client_id', 'search_date', 'date', 'result_total_data', 'result_carrier_total_data'));
    }
}
