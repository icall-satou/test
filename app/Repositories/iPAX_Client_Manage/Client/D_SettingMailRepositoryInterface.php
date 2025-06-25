<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

interface D_SettingMailRepositoryInterface
{
    /**
     * 設定済のメールアドレスのデータを取得
     *
     * @param   string  $client_code    顧客コード
     * @return  array                   メールアドレス一覧データ
     */
    public function getMailSetting($client_code);

    /**
     * 通知先メールアドレスの保存
     *
     * @param   string  $client_code    顧客コード
     * @param   array   $insert_data    挿入データ
     * @return  void
     */
    public function saveMailSetting($client_code, $insert_data);

    /**
     * 指定の顧客コードの通知先メールアドレスのデータを削除する
     *
     * @param   string  $client_code    顧客コード
     * @return  void
     */
    public function deleteMailSetting($client_code);
}
