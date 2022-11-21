<?php

namespace App\Repositories\iPAX_SELECT;

interface L_TotalMailByTimeRepositoryInterface
{
    /**
     * 日を指定して時間別集計データを取得する
     *
     * @param string    $search_date    集計日(年月日)
     * @param int       $client_id      顧客ID(nullの場合は全顧客のデータを取得)
     * @param array     $from_domain_group      FROMドメイングループから取得したFROMドメインリスト
     * @param array     $from_domain_list       ユーザーが入力したFROMドメインリスト
     * @return array
     */
    public function getTotalMailByTime($search_date, $client_id, $from_domain_group=null, $from_domain_list=null);

    /**
     * 集計日時を指定し、取得不要な顧客のデータを除外して時間別集計データを取得する
     *
     * @param string    $search_date                集計日(年月日 時)
     * @param array     $exclusion_client_id_list   検索条件に含めない顧客IDのリスト
     * @return array
     */
    public function getTotalMailByTimeConditionalExclusion($search_date, $exclusion_client_id_list);

    /**
     * 集計日を指定して時間別集計データを削除する
     *
     * @param string $search_date   削除したい集計データの日
     * @param string $search_hour   削除したい集計データの時間帯
     * @return void
     */
    public function deleteTotalMailByTime($search_date, $search_hour);
}
