<?php

namespace App\Repositories\iPAX_SELECT;

interface L_TotalMailByTimeRepositoryInterface
{
    /**
     * 時間を指定して時間別集計データを取得する
     *
     * @param date $search_date     集計日
     * @param int $client_id        顧客ID（nullの場合は全顧客のデータを取得）
     * @return array
     */
    public function getTotalMailByTime($client_id, $search_date);
}
