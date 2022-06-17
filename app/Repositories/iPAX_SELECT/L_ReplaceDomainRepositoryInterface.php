<?php

namespace App\Repositories\iPAX_SELECT;

interface L_ReplaceDomainRepositoryInterface
{
    /**
     * 指定された顧客コードのデータを検索フォームの条件で取得する
     * @param  array    $client_code_list   顧客コード
     * @param  int      $limit_cnt          取得するレコード数
     * @param  array    $where_carrier      検索条件：キャリア
     * @param  array    $where_msg_date     検索条件：受信日時
     * @return object                       L_ReplaceDomainのCollection
     */
    public function getLatestDataBySearchForm($client_code_list, $limit_cnt, $where_carrier, $where_msg_date);

    /**
     * 指定されたログIDのデータを取得する
     * @param  int      $log_id         ログID
     * @return object                   L_ReplaceDomainのModel
     */
    public function getDataByLogId($log_id);

}
