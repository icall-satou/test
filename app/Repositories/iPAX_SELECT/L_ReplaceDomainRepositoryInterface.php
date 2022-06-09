<?php

namespace App\Repositories\iPAX_SELECT;

interface L_ReplaceDomainRepositoryInterface
{
    /**
     * 指定された顧客の全てのデータを取得する
     * @param  array    $client_code_list   顧客コード
     * @param  int      $limit_cnt          取得するレコード数
     * @param  date     $limit_date         取得する日時の制限
     * @return object                       L_ReplaceDomainのCollection
     */
    public function getLatestDataByClientCodeList($client_code_list, $limit_cnt, $limit_date);

    /**
     * 指定されたログIDのデータを取得する
     * @param  int      $log_id         ログID
     * @return object                   L_ReplaceDomainのModel
     */
    public function getDataByLogId($log_id);

}
