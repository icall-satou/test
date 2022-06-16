<?php

namespace App\Repositories\iPAX_SELECT;

use App\Models\iPAX_SELECT\L_ReplaceDomain;

class L_ReplaceDomainRepository implements L_ReplaceDomainRepositoryInterface
{
    /**
     * 指定された顧客のデータを検索フォームの条件で取得する
     * @param  array    $client_code_list   顧客コード
     * @param  int      $limit_cnt          取得するレコード数
     * @param  array    $where_carrier      検索条件：キャリア
     * @param  array    $where_msg_date     検索条件：受信日時
     * @return object                       L_ReplaceDomainのCollection
     */
    public function getLatestDataBySearchForm($client_code_list, $limit_cnt, $where_carrier, $where_msg_date) {
        // 顧客コードで絞り込み
        $query = L_ReplaceDomain::where(function ($q) use ($client_code_list) {
            foreach($client_code_list as $index => $client_code) {
                if ($index === array_key_first($client_code_list)) {
                    $q->where('serv_name', 'like', $client_code.'%');
                } else {
                    $q->orWhere('serv_name', 'like', $client_code.'%');
                }
            }
        });
        // 検索条件：キャリア
        if (!empty($where_carrier)) {
            if ($where_carrier != "other") {
                $query->where('carrier',$where_carrier);
            // キャリア：その他(other)の場合
            } else {
                foreach(config('const.CARRIER_LIST') as $carrier) {
                    if ($carrier != "other") {
                        $query->where('carrier','<>',$carrier);
                    }
                }
            }
        }

        // 検索条件：受信日時
        if (!empty($where_msg_date['from'])) {
            $query->where('msg_date', '>=', $where_msg_date['from']);
        }
        if (!empty($where_msg_date['to'])) {
            $query->where('msg_date', '<=', $where_msg_date['to']);
        }

        // 受信日時の新しい順でソート
        $query->orderBy('msg_date', 'desc');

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

}
