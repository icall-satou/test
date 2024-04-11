<?php

namespace App\Repositories\iPAX_SELECT;

interface L_TotalMailDailyRepositoryInterface
{
    /**
     *  月を指定して日別集計データを取得する
     *
     * @param string    $search_date            集計月(年月)
     * @param string    $client_code            顧客コード
     * @param array     $from_domain_group      FROMドメイングループから取得したFROMドメインリスト
     * @param array     $from_domain_list       ユーザーが入力したFROMドメインリスト
     * @return array
     */
    public function getTotalMailDaily($search_date, $client_code, $from_domain_group = null, $from_domain_list = null);

    /**
     *  指定した日にちから指定日までの集計データを取得する
     * ※週間集計データ取得用
     * @param string    $start_date             開始日
     * @param string    $end_date               終了日
     * @param string    $client_code            顧客コード
     * @param array     $from_domain_group      FROMドメイングループから取得したFROMドメインリスト
     * @param array     $from_domain_list       ユーザーが入力したFROMドメインリスト
     * @return array
     */
    public function getTotalMailDailyBetween($start_date, $end_date, $client_code, $from_domain_group = null, $from_domain_list = null);

    /**
     * 集計日を指定して時間別集計データを削除する
     *
     * @param string $search_date   削除したい集計データの日
     * @return void
     */
    public function deleteTotalMailDaily($search_date);
}
