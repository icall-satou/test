<?php

namespace App\Repositories\iPAX_SELECT;

use App\Models\iPAX_SELECT\L_CheckmailSend;
use Carbon\Carbon;

class L_CheckmailSendRepository implements L_CheckmailSendRepositoryInterface
{

    //クラス定数
    const SEARCH_TYPE_BY_TIME = "by_time";  // 時間別指定
    const SEARCH_TYPE_DAILY = "daily";      // 日別指定


    public function getSendData($search_date, $search_hour)
    {
        // 送信データを取得する
        $query = L_CheckmailSend::select('carrier');
        $query->selectRaw('COUNT(log_id) as count_send');
        // 顧客IDを切り出す
        $query->selectRaw("SUBSTRING(serv_name, 1, CHARINDEX('.', serv_name) - 1) AS client_code");

        $query->where('mail_id', '<>', 0);

        $from_date = null;
        $to_date = null;
        if ($search_hour) {
            // 時間が指定されている場合は、時間別集計
            $from_date = Carbon::parse($search_date.$search_hour.':00')->format('Y-m-d H:i:00');
            $to_date = Carbon::parse($search_date.$search_hour.':59')->format('Y-m-d H:i:59');
        } else {
            // 時間が指定されていない場合は、日別集計
            $from_date = Carbon::parse($search_date.'00:00')->format('Y-m-d H:i:00');
            $to_date = Carbon::parse($search_date.'23:59')->format('Y-m-d H:i:59');
        }

        $query->where('ins_date', '>=', $from_date);
        $query->where('ins_date', '<=', $to_date);

        $query->groupByRaw("SUBSTRING(serv_name, 1, CHARINDEX('.', serv_name) - 1)");
        $query->groupBy('carrier');

        return $query->get();
    }
}
