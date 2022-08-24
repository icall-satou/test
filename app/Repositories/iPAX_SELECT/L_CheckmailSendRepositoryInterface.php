<?php

namespace App\Repositories\iPAX_SELECT;

interface L_CheckmailSendRepositoryInterface
{
    /**
     * 送信データを時間別に取得する
     *
     * @param   string $search_date_and_hour    年月日と時をセットにした時間
     * @return  array                           時間別の送信データ集計結果
     */
    public function getSendDataByTime($search_date_and_hour);
}
