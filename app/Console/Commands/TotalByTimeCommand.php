<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use App\Models\iPAX_Client_Manage\M_ClientCode;

use App\Repositories\iPAX_SELECT\L_ReplaceDomainRepositoryInterface;
use App\Repositories\iPAX_SELECT\L_CheckmailSendRepositoryInterface;
use App\Models\iPAX_SELECT\L_TotalMailByTime;

class TotalByTimeCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:TotalByTimeCommand';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '時間別着弾集計';

    const CARRIER_OTHER = "other";  // キャリア「その他」
    const SEARCH_TYPE_BY_TIME = "by_time";  // 時間別指定

    protected $L_CheckmailSend_repository;
    protected $L_ReplaceDomain_repository;

    public function __construct(
        L_CheckmailSendRepositoryInterface $L_CheckmailSend_repository,
        L_ReplaceDomainRepositoryInterface $L_ReplaceDomain_repository
    )
    {
        $this->L_CheckmailSend_repository = $L_CheckmailSend_repository;
        $this->L_ReplaceDomain_repository = $L_ReplaceDomain_repository;
    }

    /**
     * 時間別着弾集計処理
     *
     * @return int
     */
    public function handle()
    {
        $one_hour_ago_timestamp = strtotime('-1 hour', time());
        // 検索日（本日）
        $search_date = date("Y-m-d", $one_hour_ago_timestamp);
        // 検索時刻（1時間前）
        $search_hour = date("H", $one_hour_ago_timestamp);

        // 顧客コードを指定することで、顧客IDを取得できるようにデータを整形する
        $client_code_all_list = M_ClientCode::all();
        $client_id_from_code = [];
        foreach ($client_code_all_list as $value) {
            $client_id_from_code[$value["client_code"]] = $value["client_id"];
        }

        // キャリア・顧客別にデータを集計する
        // 受信データを取得
        $receive_data = $this->L_ReplaceDomain_repository->getReceiveData($search_date, $search_hour);
        // 送信データを取得
        $send_data = $this->L_CheckmailSend_repository->getSendData($search_date, $search_hour);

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
                        "tally_date" => $search_date,                           // 集計日（年・月・日）
                        "time_period" => $search_hour                           // 集計時間帯（時）
                    ];
                }
            }
        }

        // 時間別集計テーブルに、取得したデータを格納
        L_TotalMailByTime::insert($save_data);
    }
}
