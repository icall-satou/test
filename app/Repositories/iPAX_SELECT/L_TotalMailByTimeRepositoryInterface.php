<?php

namespace App\Repositories\iPAX_SELECT;

interface L_TotalMailByTimeRepositoryInterface
{
    /**
     * 日を指定して時間別集計データを取得する
     *
     * @param string    $search_date    集計日(年月日)
     * @param int       $client_id      顧客ID(nullの場合は全顧客のデータを取得)
     * @return array
     */
    public function getTotalMailByTime($search_date, $client_id);

    /**
     * 集計日を指定して時間別集計データを削除する
     *
     * @param string $search_date   削除したい集計データの日
     * @param string $search_hour   削除したい集計データの時間帯
     * @return void
     */
    public function deleteTotalMailByTime($search_date, $search_hour);
}
