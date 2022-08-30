<?php

namespace App\Repositories\iPAX_SELECT;

interface L_ReplaceDomainRepositoryInterface
{
    /**
     * 指定された顧客コードのデータを検索フォームの条件で取得する
     * @param  array    $client_code_list   顧客コード
     * @param  int      $limit_cnt          取得するレコード数
     * @param  array    $where_param        検索条件
     * @return object                       L_ReplaceDomainのCollection
     */
    public function getLatestDataBySearchForm($client_code_list, $limit_cnt, $where_param);

    /**
     * 指定されたログIDのデータを取得する
     * @param  int      $log_id         ログID
     * @return object                   L_ReplaceDomainのModel
     */
    public function getDataByLogId($log_id);

    /**
     * 着弾データを時間別に取得する
     *
     * @param   string  $search_date_and_hour   年月日と時をセットにした時間
     * @return  array                           時間別の着弾データ集計結果
     */
    public function getReceiveDataByTime($search_date_and_hour);
}
