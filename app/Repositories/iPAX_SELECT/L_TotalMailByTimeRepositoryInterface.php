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
}
