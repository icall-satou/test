<?php

namespace App\Repositories\iPAX_SELECT;

use App\Models\iPAX_SELECT\L_CheckmailSend;
use Carbon\Carbon;

class L_CheckmailSendRepository implements L_CheckmailSendRepositoryInterface
{
    /**
     * 送信データを時間別に取得する
     *
     * @param   string $search_date_and_hour    年月日と時をセットにした時間
     * @return  array                           時間別の送信データ集計結果
     */
    public function getSendDataByTime($search_date_and_hour)
    {
        $query = L_CheckmailSend::select('carrier');
        $query->selectRaw('COUNT(log_id) as count_send');
        // 顧客IDを切り出す
        $query->selectRaw("SUBSTRING(serv_name, 1, CHARINDEX('.', serv_name) - 1) AS client_code");
        // mail_idが0のデータは取れていないものなので取得しない
        $query->where('mail_id', '<>', 0);

        // 時間を条件にセット
        $from_date = Carbon::parse($search_date_and_hour.':00')->format('Y-m-d H:i:00');
        $to_date = Carbon::parse($search_date_and_hour.':59')->format('Y-m-d H:i:59');
        $query->where('ins_date', '>=', $from_date);
        $query->where('ins_date', '<=', $to_date);

        $query->groupByRaw("SUBSTRING(serv_name, 1, CHARINDEX('.', serv_name) - 1)");
        $query->groupBy('carrier');

        return $query->get();
    }
}
