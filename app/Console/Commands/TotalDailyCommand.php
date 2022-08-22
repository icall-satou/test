<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use App\Models\iPAX_Client_Manage\M_ClientCode;
use App\Models\iPAX_SELECT\L_ReplaceDomain;
use App\Models\iPAX_SELECT\L_CheckmailSend;
use App\Models\iPAX_SELECT\L_TotalMailByTime;
use App\Models\iPAX_SELECT\L_TotalMailDaily;
use Carbon\Carbon;

use App\Repositories\iPAX_SELECT\L_ReplaceDomainRepositoryInterface;
use App\Repositories\iPAX_SELECT\L_CheckmailSendRepositoryInterface;
use App\Repositories\iPAX_SELECT\L_TotalMailByTimeRepositoryInterface;

class TotalDailyCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:TotalDailyCommand';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '日別着弾集計';

    const CARRIER_OTHER = "other";  // キャリア「その他」
    const SEARCH_TYPE_DAILY = "daily";      // 日別指定


    protected $L_CheckmailSend_repository;
    protected $L_ReplaceDomain_repository;
    protected $L_TotalMailByTime_repository;

    public function __construct(
        L_CheckmailSendRepositoryInterface $L_CheckmailSend_repository,
        L_ReplaceDomainRepositoryInterface $L_ReplaceDomain_repository,
        L_TotalMailByTimeRepositoryInterface $L_TotalMailByTime_repository
    )
    {
        $this->L_CheckmailSend_repository = $L_CheckmailSend_repository;
        $this->L_ReplaceDomain_repository = $L_ReplaceDomain_repository;
        $this->L_TotalMailByTime_repository = $L_TotalMailByTime_repository;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $yesterday_timestamp = strtotime('-1 day', time());
        // 検索日（1日前）
        $search_date_by_time = date("Y-m-d", $yesterday_timestamp);
        // 検索日（1日前）
        $search_day_by_time = date("d", $yesterday_timestamp);

        $one_hour_ago_timestamp = strtotime('-1 hour', time());
        // 検索日（本日）
        $search_date_daily = date("Y-m-d", $one_hour_ago_timestamp);
        // 検索時刻（1時間前）
        $search_hour_daily = date("H", $one_hour_ago_timestamp);

        // 顧客コードを指定することで、顧客IDを取得できるようにデータを整形する
        $client_code_all_list = M_ClientCode::all();
        $client_id_from_code = [];
        foreach ($client_code_all_list as $value) {
            $client_id_from_code[$value["client_code"]] = $value["client_id"];
        }

        // 1時間前までの集計データを取得(0時～22時台まで集計済)
        $total_by_time_data = $this->L_TotalMailByTime_repository->getTotalMailByTime($search_date_by_time, null);


        // 残り1時間（23時台）をキャリア・顧客別にデータを集計する
        // 受信データを取得
        $receive_data = $this->L_ReplaceDomain_repository->getReceiveData($search_date_daily, $search_hour_daily);
        // 送信データを取得
        $send_data = $this->L_CheckmailSend_repository->getSendData($search_hour_daily, $search_hour_daily);

        // 以下集計したデータを整理する
        $total_data = [];   // 顧客ごと、キャリアごとに送信数と成功数を格納する配列

        // 受信数求める
        foreach ($receive_data as $value) {
            // 取得した顧客コードから顧客IDを求める
            $client_id = $client_id_from_code[$value['client_code']];

            // 顧客ID・キャリア別に合計値求める
            $key_carrier = self::CARRIER_OTHER;
            foreach (config('const.CARRIER_LIST') as $carrier) {
                if ($value["carrier"] === $carrier) {
                    $key_carrier = $carrier;
                }
            }
            if (empty($total_data[$client_id][$key_carrier]["total_receive"])) {
                $total_data[$client_id][$key_carrier]["total_receive"] = $value["count_receive"];
            } else {
                $total_data[$client_id][$key_carrier]["total_receive"] += $value["count_receive"];
            }
        }

        // 送信数求める
        foreach ($send_data as $value) {
            // 取得した顧客コードから顧客IDを求める
            $client_id = $client_id_from_code[$value['client_code']];

            // 顧客ID・キャリア別に合計値求める
            $key_carrier = self::CARRIER_OTHER;
            foreach (config('const.CARRIER_LIST') as $carrier) {
                if ($value["carrier"] === $carrier) {
                    $key_carrier = $carrier;
                }
            }
            if (empty($total_data[$client_id][$key_carrier]["total_send"])) {
                $total_data[$client_id][$key_carrier]["total_send"] = $value["count_send"];
            } else {
                $total_data[$client_id][$key_carrier]["total_send"] += $value["count_send"];
            }
        }

        // 0～22時台までの集計データをまとめる。
        foreach ($total_by_time_data as $value) {
            // 顧客ID・キャリア別に合計値求める
            foreach (config('const.CARRIER_LIST') as $carrier) {
                if ($value["carrier"] === $carrier) {
                    if (empty($total_data[$client_id][$key_carrier]["total_send"])) {
                        $total_data[$client_id][$key_carrier]["total_send"] = $value["count_send"];
                    } else {
                        $total_data[$client_id][$key_carrier]["total_send"] += $value["count_send"];
                    }
                }
                break;
            }
        }

        // 送信成功数を求める
        $save_data = [];
        $digits_under_decimal = 2;  // 送信成功率の小数点以下桁数
        foreach ($total_data as $client_id => $value) {
            foreach (config('const.CARRIER_LIST') as $carrier) {
                if (!empty($value[$carrier]["total_receive"]) && !empty($value[$carrier]["total_send"])) {
                    $send_success_rate = ($value[$carrier]["total_receive"] / $value[$carrier]["total_send"]) * 100;
                    $send_success_rate = round($send_success_rate, $digits_under_decimal);

                    // 顧客ID・キャリア別にインサートする集計データを格納
                    $save_data[] = [
                        "carrier" => $carrier,                                  // キャリア
                        "client_id" => $client_id,                              // 顧客ID
                        "total_send" => $value[$carrier]["total_send"],         // 合計送信数
                        "total_receive" => $value[$carrier]["total_receive"],   // 合計受信数
                        "send_success_rate" => $send_success_rate,              // 送信成功率
                        "tally_date" => $search_date_by_time,                   // 集計日（年・月・日）
                        "day_period" => $search_day_by_time                     // 集計日（日）
                    ];
                }
            }
        }

        // 時間別集計テーブルに、取得したデータを格納
        L_TotalMailDaily::insert($save_data);
    }










    /**
     * 日付・キャリア別に受信数をカウントする。
     *
     * @param date $receive_date  集計する日時（年月時）
     * @param int $receive_hour  集計する時間帯（時）
     * @return array
     */
    public function getReceiveData($receive_date)
    {
        // 送信データを取得する
        $query = L_ReplaceDomain::select('carrier');
        $query->selectRaw('COUNT(log_id) as count_receive');
        $query->selectRaw("SUBSTRING(serv_name, 1, CHARINDEX('.', serv_name) - 1) AS client_code");

        $from_date = Carbon::parse($receive_date." 00:00")->format('Y-m-d H:i:00');
        $to_date = Carbon::parse($receive_date." 23:59")->format('Y-m-d H:i:59');
        $query->where('ins_date', '>=', $from_date);
        $query->where('ins_date', '<=', $to_date);

        $query->groupByRaw("SUBSTRING(serv_name, 1, CHARINDEX('.', serv_name) - 1)");
        $query->groupBy('carrier');

        return $query->get();
    }

    /**
     * 日付別・キャリア別に送信数をカウントする。
     *
     * @param date $send_date     集計する日時（年月時）
     * @return array
     */
    public function getSendData($send_date)
    {
        // 送信データを取得する
        $query = L_CheckmailSend::select('carrier');
        $query->selectRaw('COUNT(log_id) as count_send');
        $query->selectRaw("SUBSTRING(serv_name, 1, CHARINDEX('.', serv_name) - 1) AS client_code");

        $query->where('mail_id', '<>', 0);

        $from_date = Carbon::parse($send_date." 00:00")->format('Y-m-d H:i:00');
        $to_date = Carbon::parse($send_date." 23:59")->format('Y-m-d H:i:59');
        $query->where('ins_date', '>=', $from_date);
        $query->where('ins_date', '<=', $to_date);

        $query->groupByRaw("SUBSTRING(serv_name, 1, CHARINDEX('.', serv_name) - 1)");
        $query->groupBy('carrier');

        return $query->get();
    }
}
