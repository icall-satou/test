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
     * 指定された顧客の全てのデータを取得する
     * @param  int      $client_code    顧客識別子
     * @return object                   L_ReplaceDomainのCollection
     */
    public function getDataByClientCode($client_code, $limit = 100) {
        return L_ReplaceDomain::where('serv_name', 'LIKE', $client_code.'%')->limit($limit)->get();
    }

    /**
     * 指定されたログIDのデータを取得する
     * @param  int      $log_id         ログID
     * @return object                   L_ReplaceDomainのCollection
     */
    public function getDataByLogId($log_id) {
        return L_ReplaceDomain::where('log_id', $log_id)->get();

    }

}
