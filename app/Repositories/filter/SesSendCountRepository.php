<?php

namespace App\Repositories\filter;

use App\Models\filter\ses_send_count;
use Carbon\Carbon;

class SesSendCountRepository implements SesSendCountRepositoryInterface
{
    private $mongodbManager;                    // mongoDBインスタンス
    private $mongodbName;                       // 接続するDB名
    const CONNECTION_BASE = "ses_send_count";   //接続するコレクション名ベース

    /**
     *  年月を指定して日別集計データを取得する
     *
     * @param   string      $search_date    集計月(年月01)
     * @param   int         $client_id      顧客ID
     * @param   string      $client_code    顧客コード
     * @return  array       $result_array   指定した月の日別集計データ
     */
    public function getDailySesSendCount($search_date, $client_id, $client_code)
    {
        $month_beginning = (int)Carbon::parse($search_date)->startOfMonth()->format('Ymd');  // 月始め
        $month_end = (int)Carbon::parse($search_date)->endOfMonth()->format('Ymd');          // 月終わり

        $this->setMongodbSetting($client_id, $client_code);     // MongoDB接続
        $filters = array(
            'ses_id' => ['$gte' => $month_beginning, '$lte' => $month_end]
        );
        $options = array(
            'sort' => ['ses_id' => 1]
        );

        $select_query = new \MongoDB\Driver\Query($filters, $options);
        $result = $this->mongodbManager->executeQuery($this->mongodbName.'.'.self::CONNECTION_BASE, $select_query);

        return $result;
    }

    /**
     * 年月日を指定して時間別集計データを取得する
     *
     * @param   string      $search_date    集計月(年月)
     * @param   int         $client_id      顧客ID
     * @param   string      $client_code    顧客コード
     * @return  array       $result         指定した日の集計データ
     */
    public function getHourlySesSendCount($search_date, $client_id, $client_code)
    {
        $this->setMongodbSetting($client_id, $client_code);   // MongoDB接続

        $select_query = new \MongoDB\Driver\Query([], []);
        $result = $this->mongodbManager->executeQuery($this->mongodbName.'.'.self::CONNECTION_BASE.$search_date, $select_query);
        return $result;
    }

    /**
     * 直近24時間前までの送信数データを取得する
     *
     * @param   string      $search_date    集計月(年月01)
     * @param   int         $client_id      顧客ID
     * @param   string      $client_code    顧客コード
     * @return  array       $result         指定した日の送信数データ
     */
    public function getLastDaySendNumCount($search_date, $client_id, $client_code)
    {
        $this->setMongodbSetting($client_id, $client_code);   // MongoDB接続

        $filters = array('ins_date' => [ '$gt' => date("Y-m-d H:i:s",strtotime("-1 day"))]);

        $select_query = new \MongoDB\Driver\Query($filters, []);
        $result = $this->mongodbManager->executeQuery($this->mongodbName.'.'.self::CONNECTION_BASE.$search_date, $select_query);
        return $result;
    }

    /**
     * 配信タイプを取得する処理
     *
     * @param   int       $client_id      顧客ID
     * @param   string    $client_code    顧客コード
     * @param   string    $mail_address   対象ユーザーのメールアドレス
     * @param   string    $from_domain    対象ユーザーのFROMドメイン
     * @return  int       $send_type      配信タイプ
     */
    public function getSendType($client_id, $client_code, $mail_address, $from_domain)
    {
        // MongoDB接続
        $this->setMongodbSetting($client_id, $client_code);

        // 検索条件
        $filters = array(
            'mail_address' => $mail_address
            , 'from_domain' => $from_domain
        );
        $options = array(
            'sort' => ['ins_date' => -1]    // 直近の配信状況を取得するため、追加日時順
        );

        //データ取得
        $select_query = new \MongoDB\Driver\Query($filters, $options);
        $now_date = Carbon::now()->format('Ymd');
        $opt_out_mail_keep_day = config('const.OPT_OUT_MAIL_KEEP_DAY_DEFAULT');
        if (isset(config('const.OPT_OUT_MAIL_KEEP_DAY')[$client_code])) {
            $opt_out_mail_keep_day = config('const.OPT_OUT_MAIL_KEEP_DAY')[$client_code];
        }

        $send_type = config('const.OPT_MAIL_SEND_TYPE')['NONE'];    // 配信タイプ
        for ($i = 0; $i < $opt_out_mail_keep_day; $i++) {
            $now_date -= $i;
            $result = $this->mongodbManager->executeQuery($this->mongodbName.'.'.self::CONNECTION_BASE.$now_date, $select_query);

            // 一番直近のデータから配信タイプを取得する
            $ses_send_count_list = $result->toArray();
            if (count($ses_send_count_list) > 0) {
                $send_type = intval($ses_send_count_list[0]->send_type);
                break;
            }
        }

        return $send_type;
    }


    /**
     * 顧客ごとの設定を使用して、Opt+のMongoDBに接続する
     *
     * @param   int         $client_id      顧客ID
     * @param   string      $client_code    顧客コード
     * @return  void
     */
    public function setMongodbSetting($client_id, $client_code)
    {
        // MongoDB接続設定取得
        $connection_name = config('database.filter').$client_id.".".$client_code;

        if (empty(config('database.connections.'.$connection_name))) {
            // 接続設定が無い場合はエラー画面にリダイレクト
            abort(403);
        }

        $mongo_auto_info = array(
            'username' =>config('database.connections.'.$connection_name.".username")
            , 'password' => config('database.connections.'.$connection_name.".password")
        );
        $mongo_connect_host = config('database.connections.'.$connection_name.".host");
        $mongo_connect_port = config('database.connections.'.$connection_name.".port");
        $this->mongodbName = config('database.filter');

        $this->mongodbManager = new \MongoDB\Driver\Manager("mongodb://".$mongo_connect_host.":".$mongo_connect_port, $mongo_auto_info);
    }
}
