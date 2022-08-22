<?php

namespace App\Repositories\iPAX_SELECT;

interface L_CheckmailSendRepositoryInterface
{
    /**
     * 時間別・キャリア別に送信数をカウントする。
     *
     * @param date $send_date     集計する日時（年月時）
     * @return array
     */
    public function getSendData($search_date, $search_hour);
}
