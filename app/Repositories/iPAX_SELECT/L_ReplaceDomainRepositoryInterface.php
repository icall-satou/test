<?php

namespace App\Repositories\iPAX_SELECT;

interface L_ReplaceDomainRepositoryInterface
{
    /**
     * 全てのデータを取得する
     * @param  int      $limit  取得するレコード数
     * @return object           L_ReplaceDomainのCollection
     */
    public function getAll($limit);

    /**
     * 指定された顧客の全てのデータを取得する
     * @param  int      $client_code    顧客識別子
     * @return object                   L_ReplaceDomainのCollection
     */
    public function getDataByClientCode($client_code, $limit);

    /**
     * 指定されたログIDのデータを取得する
     * @param  int      $log_id         ログID
     * @return object                   L_ReplaceDomainのCollection
     */
    public function getDataByLogId($log_id);

}
