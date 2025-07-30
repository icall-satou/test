<?php

namespace App\Repositories\filter;

interface SendCountRepositoryInterface
{
    /**
     *  年月を指定して日別集計データを取得する
     *
     * @param   string      $search_date    集計月(年月01)
     * @param   int         $client_id      顧客ID
     * @param   string      $client_code    顧客コード
     * @param   int         $send_type      送信種別
     * @return  array       $result_array   指定した月の日別集計データ
     */
    public function getDailyCarrierCount($search_date, $client_id, $client_code, $send_type);

    /**
     * 年月日を指定して時間別集計データを取得する
     *
     * @param   string      $search_date    集計月(年月)
     * @param   int         $client_id      顧客ID
     * @param   string      $client_code    顧客コード
     * @param   int         $send_type      送信種別
     * @return  array       $result_array   指定した日の時間別集計データ
     */
    public function getHourlyCarrierCount($search_date, $client_id, $client_code, $send_type);


    /**
     * 24時間分の時間別集計データを取得する
     *
     * @param  int         $client_id      顧客ID
     * @param  string      $client_code    顧客コード
     * @param  int         $send_type      送信種別
     * @return int         $result         24時間分の時間別集計データ
     */
    public function aggregateDailyData($client_id, $client_code, $send_type);

    /**
     * キャリアごとの直近24時間の送信数を取得する
     *
     * @param   int         $client_id      顧客ID
     * @param   string      $client_code    顧客コード
     * @param   int         $send_type      送信種別
     * @return  array       $result_total   キャリアごとの直近24時間の送信数
     */
    public function aggregateDailySendData($client_id, $client_code, $send_type);
}
