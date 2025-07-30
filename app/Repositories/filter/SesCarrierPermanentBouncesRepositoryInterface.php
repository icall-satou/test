<?php

namespace App\Repositories\filter;

interface SesCarrierPermanentBouncesRepositoryInterface
{
    /**
     * 年月を指定して日別バウンス数集計データを取得する
     *
     * @param   string      $search_date    集計月(年月01)
     * @param   int         $client_id      顧客ID
     * @param   string      $client_code    顧客コード
     * @return  array       $result_array   指定した月の日別バウンス数集計データ
     */
    public function getDailyBounceCount($search_date, $client_id, $client_code);

    /**
     * 年月日を指定して時間別バウンス数集計データを取得する
     *
     * @param   string      $search_date    集計日(年月日)
     * @param   int         $client_id      顧客ID
     * @param   string      $client_code    顧客コード
     * @return  array       $result         指定した日の時間別バウンス数集計データ
     */
    public function getHourlyBounceCount($search_date, $client_id, $client_code);

    /**
     * 直近24時間のバウンス数を取得する
     *
     * @param   int         $client_id      顧客ID
     * @param   string      $client_code    顧客コード
     * @return  array       $result_total   24時間分のバウンス数データ
     */
    public function aggregateDailyBounceData($client_id, $client_code);
}
