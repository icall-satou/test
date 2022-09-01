<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

interface D_SettingMailRepositoryInterface
{
    /**
     * 設定済のメールアドレスのデータを取得
     *
     * @param int $client_id    顧客ID
     * @return array
     */
    public function getMailSetting($client_id);

    /**
     * 通知先メールアドレスの保存
     *
     * @param int $client_id        顧客ID
     * @param array $insert_data    挿入データ
     * @return void
     */
    public function saveMailSetting($save_date, $insert_data);

    /**
     * 指定の顧客IDの通知先メールアドレスのデータを削除する
     *
     * @param int $client_id    顧客ID
     * @return void
     */
    public function deleteMailSetting($client_id);

}
