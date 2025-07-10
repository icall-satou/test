<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Repositories\iPAX_SELECT\L_TotalMailByTimeRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\D_SettingRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\D_SettingMailRepositoryInterface;
use App\Libs\CommonStringClass;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\NotificationMail;

class SendNotificationMail extends Command
{
    // コマンドの名前
    protected $signature = 'command:SendNotificationMail {--date=}';
    // コマンドの説明
    protected $description = '指定した日時の送信成功率が閾値を下回った場合にメール送信';

    protected $L_TotalMailByTime_repository;
    protected $D_Setting_repository;
    protected $D_SettingMail_repository;

    private $threshold_array;               // 各顧客の各キャリアの送信成功率の閾値を格納する配列
    private $send_mail_list;                // 通知対象リストと送信するメール本文を格納する配列
    private $mail_address_list;             // 各顧客の通知先メールアドレスを格納する配列
    private $send_mail_exclusion_list;      // メールを送らない顧客のリスト
    private $option_search_date;            // 設定した閾値とデータを比較する対象の日時
    const SEND_MAIL_ON = '1';               // メール通知を送る
    const SEND_MAIL_OFF = '0';              // メール通知を送らない

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(
        L_TotalMailByTimeRepositoryInterface $L_TotalMailByTime_repository,
        D_SettingRepositoryInterface $D_Setting_repository,
        D_SettingMailRepositoryInterface $D_SettingMail_repository
    )
    {
        $this->L_TotalMailByTime_repository = $L_TotalMailByTime_repository;
        $this->D_Setting_repository = $D_Setting_repository;
        $this->D_SettingMail_repository = $D_SettingMail_repository;

        // クラス定数初期化
        $this->threshold_array = [];
        $this->send_mail_list = [];
        $this->mail_address_list = [];
        $this->send_mail_exclusion_list = [];

        // 指定された集計日を取得
        $this->option_search_date = '';
        $this->option_search_date = $this->option('date');

        if ($this->option_search_date) {
            // 各顧客の各種設定を取得
            $this->getThreshold();
            // 各顧客の通知先メールアドレスを取得
            $this->getMailList();
            // 集計データが設定した閾値以下かどうか確認し、メール本文を作成する
            $this->checkLessThanThreshold($this->option_search_date);
            //送信成功率が設定した閾値以下場合、メールを送る
            if (!empty($this->send_mail_list)) {
                $this->sendMail();
            }
        }
    }

    /**
     * 各顧客の各種設定を取得
     *
     * @return void
     */
    public function getThreshold()
    {
        // 顧客の各キャリア閾値取得&整形
        // 各顧客の閾値取得
        $result = [];
        $result = $this->D_Setting_repository->getSetting(null);

        foreach ($result as $value) {
            if ($value['email_notification'] === self::SEND_MAIL_OFF) {
                // メール通知がOFF設定の場合は、通知除外リストに登録
                $this->send_mail_exclusion_list[] = $value['client_code'];
            } elseif ($value['email_notification'] === self::SEND_MAIL_ON) {
                foreach (config('const.CARRIER_LIST') as $carrier) {
                    // メール通知がON設定の場合は、顧客ごとに各キャリアの閾値を取得する
                    // 名前に「.」が付くキャリアは、D_Settingテーブルのカラム名では「_」に置き換えているので、変換して取得する。
                    $column_name = CommonStringClass::replacePeriodToUnderscore($carrier);
                    $this->threshold_array[$value['client_code']][$carrier] = $value[$column_name.'_rate'];

                    // 通知対象送信数
                    $this->threshold_array[$value['client_code']]['email_notification_threshold'] = $value['email_notification_threshold'];

                    // 迷惑メール判定を着弾数に「含める/含めない」設定
                    $this->threshold_array[$value['client_code']][$carrier."_without_spam_flag"] = config('const.setting.CONTAIN_SPAM_FLAG_ID');
                    if (in_array($column_name, config('const.setting.SPAM_DECISION_CARRIER_LIST'))) {
                        $this->threshold_array[$value['client_code']][$column_name.'_without_spam_flag'] = intval($value[$column_name.'_without_spam_flag']);
                    }
                }
            }
        }
    }

    /**
     * 各顧客の通知先メールアドレスを取得
     *
     * @return void
     */
    public function getMailList()
    {
        // 通知先のメールアドレスを取得
        $result = $this->D_SettingMail_repository->getMailSetting(null);
        foreach ($result as $value) {
            $this->mail_address_list[$value['client_code']][] = $value['mail_address'];
        }
    }

    /**
     * 集計データが設定した閾値以下かどうか確認し、メール本文を作成する
     *
     * @param string $date  集計日時
     * @return void
     */
    public function checkLessThanThreshold($date)
    {
        // 該当時間の集計データを取得（通知設定がOFFの顧客のデータは取得しない）
        $mail_data = $this->L_TotalMailByTime_repository->getTotalMailByTimeConditionalExclusion($date, $this->send_mail_exclusion_list);
        $digit_under_decimal = 1;   // 送信成功成功率の表示する小数点以下桁数

        // 集計データと設定した閾値の値を比較する
        foreach ($mail_data as $value) {
            $threshold = null;          // 通知を行う閾値
            $client_code = $value['client_code'];
            // 閾値の設定がされている場合、比較を行う
            if (!empty($this->threshold_array[$client_code])) {
                foreach (config('const.CARRIER_LIST') as $carrier) {
                    if ($value['carrier'] === $carrier && $value['total_send'] !== 0) {
                        // 送信数が通知対象送信数以上の場合は通知する
                        $email_notification_threshold = $this->threshold_array[$client_code]['email_notification_threshold'];
                        if ($email_notification_threshold <= $value['total_send']) {
                            // 閾値と送信成功率を比較して通知するかしないか判定する
                            $threshold = $this->threshold_array[$client_code][$carrier];    // 閾値
                            $send_success_rate = $value['send_success_rate'];               // 送信成功率
                            $total_receive = $value['total_receive'];                       // 着弾数

                            if ($this->threshold_array[$client_code][$carrier.'_without_spam_flag'] === config('const.setting.WITHOUT_SPAM_FLAG_ID')) {
                                // 迷惑メール判定を着弾扱いしない場合
                                $send_success_rate = $value['send_success_rate_without_spam'];
                                $total_receive = $value["total_receive_without_spam"];
                            }

                            if ($threshold !== null && $send_success_rate <= $threshold) {
                                //閾値の設定がnullでない、かつ送信成功率が閾値以下の場合、メールを送るようにデータを格納
                                $add_text = $carrier." ".$total_receive."/".$value['total_send']."(".number_format($send_success_rate, $digit_under_decimal)."%)\n";
                                if (empty($this->send_mail_list[$client_code])) {
                                    $this->send_mail_list[$client_code] = $add_text;
                                } else {
                                    $this->send_mail_list[$client_code] .= $add_text;
                                }
                            }
                            break;
                        }
                    }
                }
            }
        }
    }

    /**
     * 送信成功率が設定した閾値以下場合、メールを送る関数
     *
     * @return void
     */
    public function sendMail()
    {
        // 閾値を下回ったキャリアがある顧客に対してメールを送信
        foreach ($this->send_mail_list as $client_code => $value) {
            // 本文
            $text  = "下記のキャリアが設定した閾値よりも送信成功率が下回っています。\n";
            $text .= $value;
            $display_date = Carbon::parse($this->option_search_date)->format('m/d H:i');

            $to = '';                                                           // 通知先メールアドレス
            $subject = '【'.$display_date.'】着弾率アラート';                    // 件名
            $headers = 'From: '.config('mail.from.address')."\r\n";             // ヘッダー
            $opt = "-f ".config('mail.from.address');                           // envelope-from

            // 登録されているメールアドレス分、メールを送信する
            if (!empty($this->mail_address_list[$client_code])) {
                foreach ($this->mail_address_list[$client_code] as $mail) {
                    // 宛先をセット
                    $to = $mail;
                    // メール送信
                    mb_send_mail($to, $subject, $text, $headers, $opt);
                }
            }
        }
    }
}
