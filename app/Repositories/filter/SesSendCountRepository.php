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
