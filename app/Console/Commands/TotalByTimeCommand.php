<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Repositories\iPAX_SELECT\L_ReplaceDomainRepositoryInterface;
use App\Repositories\iPAX_SELECT\L_CheckmailSendRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;
use App\Models\iPAX_SELECT\L_TotalMailByTime;

class TotalByTimeCommand extends Command
{
    // コマンド名
    protected $signature = 'command:TotalByTimeCommand';
    // コマンドの説明
    protected $description = '時間別着弾集計';

    protected $L_CheckmailSend_repository;
    protected $L_ReplaceDomain_repository;
    protected $M_ClientCode_repository;

    const CARRIER_OTHER = "other";  // キャリア「その他」

    /**
     * 時間別着弾集計処理
     *
     * @return int
     */
    public function handle(
        L_CheckmailSendRepositoryInterface $L_CheckmailSend_repository,
        L_ReplaceDomainRepositoryInterface $L_ReplaceDomain_repository,
        M_ClientCodeRepositoryInterface $M_ClientCode_repository
    )
    {
        $this->L_CheckmailSend_repository = $L_CheckmailSend_repository;
        $this->L_ReplaceDomain_repository = $L_ReplaceDomain_repository;
        $this->M_ClientCode_repository = $M_ClientCode_repository;

        $one_hour_ago_timestamp = strtotime('-1 hour', time());
        // 検索日（本日）
        $search_date = date("Y-m-d", $one_hour_ago_timestamp);
        // 検索時刻（1時間前）
        $search_hour = date("H", $one_hour_ago_timestamp);

        // 顧客コードを指定することで、顧客IDを取得できるようなデータを生成する
        $client_id_from_code = $this->M_ClientCode_repository->getClientIdFromCode();

        // キャリア・顧客別にデータを集計する
        // 受信データを取得
        $receive_data = $this->L_ReplaceDomain_repository->getReceiveDataByTime($search_date.' '.$search_hour);
        // 送信データを取得
        $send_data = $this->L_CheckmailSend_repository->getSendDataByTime($search_date.' '.$search_hour);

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
        $insert_data = [];
        foreach ($total_data as $client_id => $value) {
            foreach (config('const.CARRIER_LIST') as $carrier) {
                if (!empty($value[$carrier])) {
                    $send_success_rate = 0;
                    // 0が送信成功率の計算で使われないように、送信数と着弾数をチェック
                    if (empty($value[$carrier]["total_receive"])) {
                        $value[$carrier]["total_receive"] = 0;
                    }
                    if (empty($value[$carrier]["total_send"])) {
                        $value[$carrier]["total_send"] = 0;
                    }
                    if ($value[$carrier]["total_receive"] && $value[$carrier]["total_send"]) {
                        $send_success_rate = ($value[$carrier]["total_receive"] / $value[$carrier]["total_send"]) * 100;
                        // 送信成功率は四捨五入して整数にして格納
                        $send_success_rate = round($send_success_rate);
                    }

                    // 顧客ID・キャリア別にインサートする集計データを格納
                    $insert_data[] = [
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
        L_TotalMailByTime::insert($insert_data);
    }
}
