<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Repositories\iPAX_SELECT\L_ReplaceDomainRepositoryInterface;
use App\Repositories\iPAX_SELECT\L_TotalMailByTimeRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;
use App\Models\iPAX_SELECT\L_TotalMailByTime;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TotalByTimeCommand extends Command
{
    // コマンド名
    // --date : '年:月:日 時:分'を入力
    // --send_mail : 通知メールを送信する場合 => on, しない場合 => off を入力
    protected $signature = 'command:TotalByTimeCommand {--date=} {--send_mail=}';
    // コマンドの説明
    protected $description = '時間別着弾集計';

    protected $L_ReplaceDomain_repository;
    protected $L_TotalMailByTime_repository;
    protected $M_ClientCode_repository;

    private $client_id_from_code;       // 顧客コード指定で顧客IDを取得できる配列
    const CARRIER_OTHER = "other";      // キャリア「その他」
    const OPTION_SEND_MAIL_ON = 'on';   // メール通知を送る
    const OPTION_SEND_MAIL_OFF = 'off'; // メール通知を送らない
    const INSERT_CHUNK_SIZE = 150;      // バルクインサート時の分割件数

    /**
     * 時間別着弾集計処理
     *
     * @return int
     */
    public function handle(
        L_ReplaceDomainRepositoryInterface $L_ReplaceDomain_repository,
        L_TotalMailByTimeRepositoryInterface $L_TotalMailByTime_repository,
        M_ClientCodeRepositoryInterface $M_ClientCode_repository
    )
    {
        $this->L_ReplaceDomain_repository = $L_ReplaceDomain_repository;
        $this->L_TotalMailByTime_repository = $L_TotalMailByTime_repository;
        $this->M_ClientCode_repository = $M_ClientCode_repository;

        // 顧客コードを指定することで、顧客IDを取得できるようなデータを生成する
        $this->client_id_from_code = $this->M_ClientCode_repository->getClientIdFromCode();

        // 指定された集計日を取得
        $option_search_date = '';
        $option_search_date = $this->option('date');

        if ($option_search_date) {
            // 集計日が指定されている場合、その時刻の集計を行う
            $search_date = Carbon::parse($option_search_date)->format('Y-m-d');
            $search_hour = Carbon::parse($option_search_date)->format('H');

            $this->totalByTime($search_date, $search_hour);

            // 送信日が指定されていた場合は、オプションによって通知メールを送るかどうか決める（送信する：on, 送信しない：off）
            $option_send_mail = self::OPTION_SEND_MAIL_OFF;
            if ($this->option('send_mail')) {
                $option_send_mail = $this->option('send_mail');
            }
            if ($option_send_mail === self::OPTION_SEND_MAIL_ON) {
                // 定期集計完了後、閾値を下回ったキャリアがあった場合該当の顧客にメール送信
                // オプションで送信する指定をしていた場合のみ実行
                $this->call('command:SendNotificationMail', [
                    '--date' => $search_date.' '.$search_hour.':00:00'
                ]);
            }
        } else {
            // 集計日が指定されていない場合、現在時刻を当てはめて集計
            $recount_time = config("const.RECOUNT_TIME");
            // 設定した再集計の時間分ループして集計処理を実行する
            for ($ago_hour = 1; $ago_hour <= $recount_time; $ago_hour++) {
                $sub_hour_date = Carbon::now()->subHour($ago_hour);
                $search_date = $sub_hour_date->format('Y-m-d');
                $search_hour = $sub_hour_date->format('H');

                $this->totalByTime($search_date, $search_hour);

                if ($ago_hour === 1) {
                    // 定期集計完了後、閾値を下回ったキャリアがあった場合該当の顧客にメール送信
                    // 直近1時間のデータをチェックしてメール送信
                    $this->call('command:SendNotificationMail', [
                        '--date' => $search_date.' '.$search_hour.':00:00',
                    ]);
                }
            }
        }
    }

    /**
     * 時間別着弾データ集計関数
     *
     * @param string $search_date   集計日
     * @param string $search_hour   集計時刻
     * @return void
     */
    public function totalByTime($search_date, $search_hour)
    {
        // キャリア・FROMドメイン・顧客コード別にデータを集計する
        // 着弾データを取得
        $mail_data = $this->L_ReplaceDomain_repository->getReceiveDataByTime($search_date.' '.$search_hour);

        // 以下集計したデータを整理する
        $total_data = [];   // 顧客コード・キャリア・FROMドメイン別に送信数と成功数を格納する配列
        foreach ($mail_data as $value) {
            // 顧客コード取得
            $serv_name = $value['serv_name'];
            $client_code = mb_substr($serv_name, 0, mb_strpos($serv_name, "."));

            // spam判定取得
            $spam = $value['spam'];

            // 取得した顧客コードから顧客IDを求める
            if (isset($this->client_id_from_code[$client_code])) {
                $client_id = $this->client_id_from_code[$client_code];
            } else {
                continue;
            }

            // 顧客コード・キャリア・FROMドメイン別に合計値求める
            $key_carrier = self::CARRIER_OTHER;
            foreach (config('const.CARRIER_LIST') as $carrier) {
                if ($value["carrier"] === $carrier) {
                    $key_carrier = $carrier;
                    break;
                }
            }
            $key_from_domain = $value["from_domain"];
            // 配列のインデックスにnullは不適切なので文字列に変える
            if (is_null($key_from_domain)) {
                $key_from_domain = "NULL";
            }
            
            // 集計データの初期値をセット
            if (empty($total_data[$client_code][$key_carrier][$key_from_domain])) {
                $total_data[$client_code][$key_carrier][$key_from_domain]["total_receive"] = 0;                 // 着弾数（迷惑メールも含む）
                $total_data[$client_code][$key_carrier][$key_from_domain]["total_receive_without_spam"] = 0;    // 着弾数（迷惑メールを含まない）
                $total_data[$client_code][$key_carrier][$key_from_domain]["total_send"] = 0;                    // 送信数合計
            }

            // 着弾数、送信数をカウント
            $total_data[$client_code][$key_carrier][$key_from_domain]["total_receive"] += $value["count_receive"];
            $total_data[$client_code][$key_carrier][$key_from_domain]["total_send"] += $value["count_send"];

            // spam判定されていない場合、spam判定を含まないデータの着弾数をカウント
            if ((int)$spam === config('const.SPAM_WITHOUT_ID')) {
                $total_data[$client_code][$key_carrier][$key_from_domain]["total_receive_without_spam"] += $value["count_receive"];
            }
        }

        // 送信成功数を求める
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
                    if (empty($val["total_receive_without_spam"])) {
                        $val["total_receive_without_spam"] = 0;
                    }
                    if (empty($val["total_send"])) {
                        $val["total_send"] = 0;
                    }

                    // 送信成功率を求める
                    if ($val["total_receive"] && $val["total_send"]) {
                        $send_success_rate = ($val["total_receive"] / $val["total_send"]) * 100;
                        $send_success_rate = round($send_success_rate, $digit_under_decimal);
                    }
                    if ($val["total_receive_without_spam"] && $val["total_send"]) {
                        $send_success_rate_without_spam = ($val["total_receive_without_spam"] / $val["total_send"]) * 100;
                        $send_success_rate_without_spam = round($send_success_rate, $digit_under_decimal);
                    }

                    // 一時的に文字列nullにしていたものをデータのnullに戻す
                    if ($from_domain == "NULL") {
                        $from_domain = NULL;
                    }

                    // 顧客コード・キャリア別にインサートする集計データを格納
                    $insert_data[] = [
                        "carrier" => $carrier,                                                      // キャリア
                        "client_id" => $client_id,                                                  // 顧客ID
                        "client_code" => $client_code,                                              // 顧客コード
                        "total_send" => $val["total_send"],                                         // 合計送信数
                        "total_receive" => $val["total_receive"],                                   // 合計受信数（迷惑メールを含む）
                        "send_success_rate" => $send_success_rate,                                  // 送信成功率（迷惑メールを含む）
                        "tally_date" => $search_date,                                               // 集計日（年・月・日）
                        "time_period" => $search_hour,                                              // 集計時間帯（時）
                        "from_domain" => $from_domain,                                              // FROMドメイン
                        "total_receive_without_spam" => $val["total_receive_without_spam"],         // 合計受信数（迷惑メールを着弾数に含めない）
                        "send_success_rate_without_spam" => $send_success_rate_without_spam         // 送信成功率（迷惑メールを着弾数に含めない）
                    ];
                }
            }
        }
        DB::connection(config('database.ipax_select'))->beginTransaction();
        try {
            // 再集計するため、前回集計したデータを削除する
            $this->L_TotalMailByTime_repository->deleteTotalMailByTime($search_date, $search_hour);
            // 時間別集計テーブルに、取得したデータを格納
            foreach (array_chunk($insert_data, self::INSERT_CHUNK_SIZE) as $chunk_insert_data) {
                L_TotalMailByTime::insert($chunk_insert_data);
            }
            DB::connection(config('database.ipax_select'))->commit();
        } catch (\Exception $e) {
            DB::connection(config('database.ipax_select'))->rollback();
            echo $e->getMessage();
        }
    }
}
