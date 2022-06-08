<?php

namespace App\Repositories\iPAX_SELECT;

use App\Models\iPAX_SELECT\L_ReplaceDomain;

class L_ReplaceDomainRepository implements L_ReplaceDomainRepositoryInterface
{
    /**
     * 全てのデータを取得する
     * @param  int      $limit  取得するレコード数
     * @return object           L_ReplaceDomainのCollection
     */
    public function getAll($limit = 100) {
        return L_ReplaceDomain::limit($limit)->get();
    }

    /**
     * 指定された顧客コードで受信時刻の新しいデータを取得する
     * @param  array    $client_code_list   顧客コード
     * @param  int      $limit              取得するレコード数
     * @return object                       L_ReplaceDomainのCollection
     */
    public function getLatestDataByClientCodeList($client_code_list, $limit=0) {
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

        // 受信日時の新しい順でソート
        $query->orderBy('msg_date', 'desc');

        // 取得するレコード数を指定
        if (!empty($limit)) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * 指定されたログIDのデータを取得する
     * @param  int      $log_id         ログID
     * @return object                   L_ReplaceDomainのCollection
     */
    public function getDataByLogId($log_id) {
        return L_ReplaceDomain::where('log_id', $log_id)->first();

    }

}
