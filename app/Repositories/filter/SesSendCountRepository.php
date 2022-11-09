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
     * @return  array       $result_array   指定した月の日別集計データ
     */
    public function getDailySesSendCount($search_date)
    {
        $month_beginning = (int)Carbon::parse($search_date)->startOfMonth()->format('Ymd');  // 月始め
        $month_end = (int)Carbon::parse($search_date)->endOfMonth()->format('Ymd');          // 月終わり

        $query = ses_send_count::select('ses_id', 'send_count', 'instance_name');
        $query->where('ses_id', '>=', $month_beginning);
        $query->where('ses_id', '<=', $month_end);
        $query->orderBy('ses_id', 'asc');

        return $query->get();
    }

    /**
     * 年月日を指定して時間別集計データを取得する
     *
     * @param   string      $search_date    集計月(年月)
     * @param   int         $client_id      顧客ID
     * @return  array       $result         指定した日の集計データ
     */
    public function getHourlySesSendCount($search_date, $client_id)
    {
        $this->setMongodbSetting($client_id);   // MongoDB接続
        $select_query = new \MongoDB\Driver\Query([], []);
        $result = $this->mongodbManager->executeQuery($this->mongodbName.'.'.self::CONNECTION_BASE.$search_date, $select_query);

        return $result;
    }

    /**
     * 顧客ごとの設定を使用して、Opt+のMongoDBに接続する
     *
     * @param   int         $client_id      顧客ID
     * @return  void
     */
    public function setMongodbSetting($client_id)
    {
        // MongoDB接続設定取得
        $connection_name = "filter".$client_id;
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
