<?php

namespace App\Repositories\filter;

interface OptSettingRepositoryInterface
{
    /**
     * 該当顧客のオプト設定を取得する
     *
     * @param   string $client_code     オプト設定を取得する顧客コード
     * @return  object
     */
    public function getOptSetting($client_code);

    /**
     * 該当顧客のオプト設定を更新する
     *
     * @param   string $client_code     オプト設定を更新する顧客コード
     * @return  void
     */
    public function updateOptSetting($client_code, $update_data);

    /**
     * DBの接続チェック処理
     *
     * @param   string $db_connection_name  接続するDB接続設定
     * @return  void
     */
    public function checkDbConnectionSetting($db_connection_name);
}
