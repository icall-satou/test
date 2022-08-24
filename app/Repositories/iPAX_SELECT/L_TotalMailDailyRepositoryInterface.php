<?php

namespace App\Repositories\iPAX_SELECT;

interface L_TotalMailDailyRepositoryInterface
{
    /**
     *  月を指定して日別集計データを取得する
     *
     * @param string    $search_date    集計月(年月)
     * @param int       $client_id      顧客ID
     * @return array
     */
    public function getTotalMailDaily($search_date, $client_id);
}
