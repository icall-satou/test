<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\iPAX_SELECT\L_TotalMailDaily;
use App\Repositories\iPAX_SELECT\L_TotalMailByTimeRepositoryInterface;

class TotalDailyCommand extends Command
{
    // コマンド名
    protected $signature = 'command:TotalDailyCommand';
    // コマンドの説明
    protected $description = '日別着弾集計';

    protected $L_TotalMailByTime_repository;

    /**
     * 時間別着弾集計処理
     *
     * @return int
     */
    public function handle(L_TotalMailByTimeRepositoryInterface $L_TotalMailByTime_repository)
    {
        $this->L_TotalMailByTime_repository = $L_TotalMailByTime_repository;

        $yesterday_timestamp = strtotime('-1 day', time());
        // 検索日（1日前）
        $search_date = date("Y-m-d", $yesterday_timestamp);
        // 検索日（1日前）
        $search_day = date("d", $yesterday_timestamp);

        // L_TotalMailByTimeテーブルから前日のデータ(0時台～23時台)を取得する
        $total_by_time_data = $this->L_TotalMailByTime_repository->getTotalMailByTime($search_date, null);

        // 以下集計したデータを整理する
        $total_data = [];   // 顧客ごと、キャリアごとに送信数と着弾数、成功数を格納する配列

        // 前日の時間別集計データをまとめる
        foreach ($total_by_time_data as $value) {
            // 顧客ID・キャリア別に昨日の送信数、着弾数の合計値求める
            foreach (config('const.CARRIER_LIST') as $carrier) {
                $client_id = $value['client_id'];
                if ($value["carrier"] === $carrier) {
                    if (empty($total_data[$client_id][$carrier])) {
                        $total_data[$client_id][$carrier]["total_send"] = $value["total_send"];
                        $total_data[$client_id][$carrier]["total_receive"] = $value["total_receive"];
                    } else {
                        $total_data[$client_id][$carrier]["total_send"] += $value["total_send"];
                        $total_data[$client_id][$carrier]["total_receive"] += $value["total_receive"];
                    }
                    break;
                }
            }
        }

        // 顧客ID・キャリア別に日別の送信成功数を求める
        $insert_data = [];
        foreach ($total_data as $client_id => $value) {
            foreach (config('const.CARRIER_LIST') as $carrier) {
                if (!empty($value[$carrier])) {
                    $send_success_rate = 0;
                    // 0が送信成功率の計算で使われないように、送信数と着弾数をチェック
                    if (empty($value[$carrier]["total_receive"])) {
                        $value[$carrier]["total_receive"] = 0;
                    } elseif (empty($value[$carrier]["total_send"])) {
                        $value[$carrier]["total_send"] = 0;
                    }
                    if ($value[$carrier]["total_receive"] && $value[$carrier]["total_receive"]) {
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
                        "day_period" => $search_day                             // 集計日（日）
                    ];
                }
            }
        }
        // 時間別集計テーブルに、取得したデータを格納
        L_TotalMailDaily::insert($insert_data);
    }
}
