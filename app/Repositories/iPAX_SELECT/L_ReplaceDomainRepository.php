<?php

namespace App\Repositories\iPAX_SELECT;

use App\Models\iPAX_SELECT\L_ReplaceDomain;
use Carbon\Carbon;

class L_ReplaceDomainRepository implements L_ReplaceDomainRepositoryInterface
{
    //クラス定数
    const SEARCH_TYPE_BY_TIME = "by_time";  // 時間別指定
    const SEARCH_TYPE_DAILY = "daily";      // 日別指定

    /**
     * 指定された顧客のデータを検索フォームの条件で取得する
     * @param  array    $client_code_list   顧客コード
     * @param  int      $limit_cnt          取得するレコード数
     * @param  array    $where_param        検索条件
     * @return object                       L_ReplaceDomain, L_CheckmailSendのCollection
     */
    public function getLatestDataBySearchForm($client_code_list, $limit_cnt, $where_param) {
        $query = L_ReplaceDomain::select('L_ReplaceDomain.log_id as mail_log_id', 'L_ReplaceDomain.msg_date', 'L_ReplaceDomain.ins_date as received_date', 'L_ReplaceDomain.domain', 'L_ReplaceDomain.spam', 'L_CheckmailSend.log_id as send_log_id', 'L_CheckmailSend.carrier', 'L_CheckmailSend.serv_name', 'L_CheckmailSend.ins_date as send_date');

        $query->rightJoin('L_CheckmailSend', function ($join) {
            $join->on('L_ReplaceDomain.send_log_id', '=', 'L_CheckmailSend.log_id');
            $join->where('L_CheckmailSend.mail_id', '<>', 0);
        });

        // 顧客コードで絞り込み
        $query->where(function ($q) use ($client_code_list) {
            foreach ($client_code_list as $index => $client_code) {
                if ($index === array_key_first($client_code_list)) {
                    $q->where('L_CheckmailSend.serv_name', 'like', $client_code.'%');
                } else {
                    $q->orWhere('L_CheckmailSend.serv_name', 'like', $client_code.'%');
                }
            }
        });

        // 検索条件：着弾状況
        $use_received_date_flag = true;
        if (!empty($where_param['mail_status'])) {
            if ($where_param['mail_status'] === config('const.MAIL_STATUS_LIST.unreceived')) {
                // 未受信 :「送信データのみある場合」のデータのみを取得
                $query->whereNull('L_ReplaceDomain.log_id');
                $use_received_date_flag = false;
            } elseif ($where_param['mail_status'] === config('const.MAIL_STATUS_LIST.received')) {
                // 受信済 :「送信データと受信データがある場合」のデータのみを取得
                $query->whereNotNull('L_ReplaceDomain.log_id');
            }
        }

        // 検索条件：送信日時(L_CheckmailSend)
        if (!empty($where_param['msg_send_date']['from'])) {
            $query->where('L_CheckmailSend.ins_date', '>=', $where_param['msg_send_date']['from']);
        }
        if (!empty($where_param['msg_send_date']['to'])) {
            $query->where('L_CheckmailSend.ins_date', '<=', $where_param['msg_send_date']['to']);
        }

        // 検索条件：受信日時(L_ReplaceDomain)
        if ($use_received_date_flag) {
            if (!empty($where_param['msg_date']['from'])) {
                $query->where('L_ReplaceDomain.ins_date', '>=', $where_param['msg_date']['from']);
            }
            if (!empty($where_param['msg_date']['to'])) {
                $query->where('L_ReplaceDomain.ins_date', '<=', $where_param['msg_date']['to']);
            }
        }

        // 検索条件：キャリア(L_CheckmailSend)
        if (!empty($where_param['carrier'])) {
            if ($where_param['carrier'] !== "other") {
                $query->where('L_CheckmailSend.carrier', $where_param['carrier']);
            // キャリア：その他(other)の場合
            } else {
                foreach (config('const.CARRIER_LIST') as $carrier) {
                    if ($carrier !== "other") {
                        $query->where('L_CheckmailSend.carrier', '<>', $carrier);
                    }
                }
            }
        }

        // 検索条件：FORMドメイン(L_ReplaceDomain)
        if (!empty($where_param['from_domain'])) {
            // 部分一致検索を行う
            $query->where('L_ReplaceDomain.domain', 'like', '%'.$where_param['from_domain'].'%');
        }

        // 検索条件：FORMドメイングループ(L_ReplaceDomain)
        if (!empty($where_param['from_domain_group'])) {
            $query->whereIn('L_ReplaceDomain.domain', $where_param['from_domain_group']);
        }

        // 検索条件：送信種別(L_CheckmailSend)
        // [L_CheckmailSend]の「serv_name」に応じて、どの送信種別か判定
        if (!empty($where_param['send_type'])) {
            $send_type_list = config('const.SEND_TYPE_LIST');
            if ($where_param['send_type'] === $send_type_list['name']['ipax_select']) {
                // SELECTはその他扱いで判定
                foreach ($send_type_list['condition'] as $value) {
                    if ($value['search_condition'] !== '') {
                        $query->where('L_CheckmailSend.serv_name', 'not like', '%'.$value['search_condition'].'%');
                    }
                }
            } else {
                foreach ($send_type_list['condition'] as $key => $value) {
                    if ($value['search_condition'] !== '' && $where_param['send_type'] === $send_type_list['name'][$key]) {
                        $query->where('L_CheckmailSend.serv_name', 'like', '%'.$value['search_condition'].'%');
                    }
                }
            }
        }

        // 検索条件：SPAM判定(L_ReplaceDomain)
        if (isset($where_param['spam'])) {
            $query->where('L_ReplaceDomain.spam', '=', intval($where_param['spam']));
        }

        // 送信日時の新しい順でソート
        $query->orderBy('L_CheckmailSend.ins_date', 'desc');
        $query->orderBy('L_ReplaceDomain.ins_date', 'desc');

        return $query->paginate($limit_cnt);
    }

    /**
     * 指定されたログIDのデータを取得する
     * @param  int      $log_id         ログID
     * @return object                   L_ReplaceDomainのModel
     */
    public function getDataByLogId($log_id) {
        return L_ReplaceDomain::where('log_id', $log_id)->first();

    }

    /**
     * 着弾データを時間別に取得する
     *
     * @param   string  $search_date_and_hour   年月日と時をセットにした時間
     * @return  array                           時間別の着弾データ集計結果
     */
    public function getReceiveDataByTime($search_date_and_hour)
    {
        $query = L_ReplaceDomain::select('L_CheckmailSend.carrier', 'L_ReplaceDomain.domain as from_domain');
        $query->selectRaw('COUNT(L_ReplaceDomain.log_id) as count_receive');
        $query->selectRaw('COUNT(L_CheckmailSend.log_id) as count_send');
        // 顧客IDを切り出す
        $query->selectRaw("SUBSTRING(L_CheckmailSend.serv_name, 1, CHARINDEX('.', L_CheckmailSend.serv_name) - 1) AS client_code");

        $query->rightJoin('L_CheckmailSend', function ($join) {
            $join->on('L_ReplaceDomain.send_log_id', '=', 'L_CheckmailSend.log_id');
            $join->where('L_CheckmailSend.mail_id', '<>', 0);
        });

        // 時間を条件にセット
        $from_date = Carbon::parse($search_date_and_hour.':00')->format('Y-m-d H:i:00');
        $to_date = Carbon::parse($search_date_and_hour.':59')->format('Y-m-d H:i:59');
        $query->where('L_CheckmailSend.ins_date', '>=', $from_date);
        $query->where('L_CheckmailSend.ins_date', '<=', $to_date);

        $query->groupByRaw("SUBSTRING(L_CheckmailSend.serv_name, 1, CHARINDEX('.', L_CheckmailSend.serv_name) - 1)");
        $query->groupBy('L_CheckmailSend.carrier', 'L_ReplaceDomain.domain');
        $query->orderBy('L_CheckmailSend.carrier');
        return $query->get();
    }
}
