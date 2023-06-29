<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\iPAX_SELECT\L_TotalMailDaily;
use App\Repositories\iPAX_SELECT\L_TotalMailByTimeRepositoryInterface;
use App\Repositories\iPAX_SELECT\L_TotalMailDailyRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TotalDailyCommand extends Command
{
    // コマンド名(オプションには、'年:月:日'を入力)
    protected $signature = 'command:TotalDailyCommand {--date=}';
    // コマンドの説明
    protected $description = '日別着弾集計';

    protected $L_TotalMailByTime_repository;
    protected $L_TotalMailDaily_repository;

    const FROM_HOUR = 0;            // 0時
    const TO_HOUR = 23;             // 23時
    const INSERT_CHUNK_SIZE = 150;  // バルクインサート時の分割件数

    /**
     * 日別着弾集計処理
     *
     * @return int
     */
    public function handle(
        L_TotalMailByTimeRepositoryInterface $L_TotalMailByTime_repository,
        L_TotalMailDailyRepositoryInterface $L_TotalMailDaily_repository
    )
    {
        $this->L_TotalMailByTime_repository = $L_TotalMailByTime_repository;
        $this->L_TotalMailDaily_repository = $L_TotalMailDaily_repository;

        // 指定された集計日を取得
        $option_search_date = '';
        $option_search_date = $this->option('date');

        if ($option_search_date) {
            // 集計日が指定されている場合、日を指定して集計を行う
            $search_date = Carbon::parse($option_search_date)->format('Y-m-d');
            // 指定した日の時間別集計を再取得
            for ($hour = self::FROM_HOUR; $hour <= self::TO_HOUR; $hour++) {
                $this->call('command:TotalByTimeCommand', [
                    '--date' => $search_date.' '.$hour.':00:00'
                ]);
            }
            $this->totalByDaily($search_date);
        } else {
            // 集計日が指定されていない場合、現在時刻を当てはめて集計
            $sub_hour_date = Carbon::now()->subDay();
            $search_date = $sub_hour_date->format('Y-m-d');
            $this->totalByDaily($search_date);
        }
    }

    /**
     * 日別着弾データ集計関数
     *
     * @param string $search_date   集計日(年月日)
     * @return void
     */
    public function totalByDaily($search_date)
    {
        // L_TotalMailByTimeテーブルから指定の日のデータ(0時台～23時台)を取得する
        $total_by_time_data = $this->L_TotalMailByTime_repository->getTotalMailByTime($search_date, null);

        // 以下集計したデータを整理する
        $total_data = [];   // 顧客コード・キャリア・FROMドメイン別に送信数と着弾数、成功数を格納する配列

        // 時間別集計データをまとめる
        foreach ($total_by_time_data as $value) {
            // 顧客コード・キャリア・FROMドメイン別に送信数、着弾数の合計値求める
            foreach (config('const.CARRIER_LIST') as $carrier) {
                $client_id = $value['client_id'];
                $client_code = $value['client_code'];
                $from_domain = $value['from_domain'];

                // 配列のインデックスにnullは不適切なので文字列に変える
                if (is_null($from_domain)) {
                    $from_domain = "NULL";
                }

                if ($value["carrier"] === $carrier) {
                    if (empty($total_data[$client_code][$carrier][$from_domain])) {
                        // 総送信数
                        $total_data[$client_code][$carrier][$from_domain]["total_send"] = $value["total_send"];
                        // 着弾数合計（迷惑メールを含める）
                        $total_data[$client_code][$carrier][$from_domain]["total_receive"] = $value["total_receive"];
                        // 着弾数合計（迷惑メールを含めない）
                        $total_data[$client_code][$carrier][$from_domain]["total_receive_without_spam"] = $value["total_receive_without_spam"];
                    } else {
                        $total_data[$client_code][$carrier][$from_domain]["total_send"] += $value["total_send"];
                        $total_data[$client_code][$carrier][$from_domain]["total_receive"] += $value["total_receive"];
                        $total_data[$client_code][$carrier][$from_domain]["total_receive_without_spam"] += $value["total_receive_without_spam"];
                    }
                    break;
                }
            }
        }

        // 顧客コード・キャリア・FROMドメイン別に日別の送信成功数を求める
        $insert_data = [];
        $digit_under_decimal = 1;   // 送信成功成功率の小数点以下桁数
        foreach ($total_data as $client_code => $value) {
            foreach (config('const.CARRIER_LIST') as $carrier) {
                if (empty($value[$carrier])) {
                    continue;
                }
                foreach ($value[$carrier] as $from_domain => $val) {
                    $send_success_rate = 0.0;               // 送信成功率（迷惑メールを着弾数にカウントする場合）
                    $send_success_rate_without_spam = 0.0;  // 送信成功率（迷惑メールを着弾数にカウントしない場合）

                    // 0が送信成功率の計算で使われないように、送信数と着弾数をチェック
                    if (empty($val["total_receive"])) {
                        $val["total_receive"] = 0;
                    }
                    if (empty($val["total_send"])) {
                        $val["total_send"] = 0;
                    }
                    if (empty($val["total_receive_without_spam"])) {
                        $val["total_receive_without_spam"] = 0;
                    }

                    // 送信成功率を求める
                    if ($val["total_receive"] && $val["total_send"]) {
                        $send_success_rate = ($val["total_receive"] / $val["total_send"]) * 100;
                        $send_success_rate = round($send_success_rate, $digit_under_decimal);
                    }
                    if ($val["total_receive"] && $val["total_receive_without_spam"]) {
                        $send_success_rate_without_spam = ($val["total_receive_without_spam"] / $val["total_send"]) * 100;
                        $send_success_rate_without_spam = round($send_success_rate_without_spam, $digit_under_decimal);
                    }

                    // 一時的に文字列nullにしていたものをデータのnullに戻す
                    if ($from_domain == "NULL") {
                        $from_domain = NULL;
                    }

                    $search_day = Carbon::parse($search_date)->format('d');
                    // 顧客ID・キャリア別にインサートする集計データを格納
                    $insert_data[] = [
                        "carrier" => $carrier,                                              // キャリア
                        "client_id" => $client_id,                                          // 顧客ID
                        "client_code" => $client_code,                                      // 顧客コード
                        "total_send" => $val["total_send"],                                 // 合計送信数
                        "total_receive" => $val["total_receive"],                           // 合計受信数（迷惑メールを着弾数に含める）
                        "send_success_rate" => $send_success_rate,                          // 送信成功数（迷惑メールを着弾数に含める）
                        "tally_date" => $search_date,                                       // 集計日（年・月・日）
                        "day_period" => $search_day,                                        // 集計日（日）
                        "from_domain" => $from_domain,                                      // FROMドメイン
                        "total_receive_without_spam" => $val["total_receive_without_spam"], // 合計受信数（迷惑メールを着弾数に含めない）
                        "send_success_rate_without_spam" => $send_success_rate_without_spam // 送信成功率（迷惑メールを着弾数に含めない）
                    ];
                }
            }
        }

        DB::connection(config('database.ipax_select'))->beginTransaction();
        try {
            // 再集計するため、前回集計した日別データを削除する
            $this->L_TotalMailDaily_repository->deleteTotalMailDaily($search_date);
            // 時間別集計テーブルに、取得したデータを格納
            foreach (array_chunk($insert_data, self::INSERT_CHUNK_SIZE) as $chunk_insert_data) {
                L_TotalMailDaily::insert($chunk_insert_data);
            }
            DB::connection(config('database.ipax_select'))->commit();
        } catch (\Exception $e) {
            DB::connection(config('database.ipax_select'))->rollback();
            echo $e->getMessage();
        }
    }
}
