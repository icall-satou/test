<?php

namespace App\Repositories\filter;

interface SesSendCountRepositoryInterface
{
    /**
     *  年月を指定して日別集計データを取得する
     *
     * @param   string      $search_date    集計月(年月01)
     * @param   int         $client_id      顧客ID
     * @param   string      $client_code    顧客コード
     * @return  array       $result_array   指定した月の日別集計データ
     */
    public function getDailySesSendCount($search_date, $client_id, $client_code);

    /**
     * 年月日を指定して時間別集計データを取得する
     *
     * @param   string      $search_date    集計月(年月)
     * @param   int         $client_id      顧客ID
     * @param   string      $client_code    顧客コード
     * @return  array       $result         指定した日の集計データ
     */
    public function getHourlySesSendCount($search_date, $client_id, $client_code);

    /**
     * 配信タイプを取得する処理
     *
     * @param   int       $client_id      顧客ID
     * @param   string    $client_code    顧客コード
     * @param   string    $mail_address   対象ユーザーのメールアドレス
     * @param   string    $from_domain    対象ユーザーのFROMドメイン
     * @return  int       $send_type      配信タイプ
     */
    public function getSendType($client_id, $client_code, $mail_address, $from_domain);

    /**
     * 顧客ごとの設定を使用して、Opt+のMongoDBに接続する
     *
     * @param   int         $client_id      顧客ID
     * @param   string      $client_code    顧客コード
     * @return  void
     */
    public function setMongodbSetting($client_id, $client_code);
}
