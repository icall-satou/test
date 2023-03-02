<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

interface D_SettingRepositoryInterface
{
    /**
     * 保存済みの各種設定データを取得
     *
     * @param   string  $client_code    顧客コード
     * @return  void
     */
    public function getSetting($client_code);

    /**
     * 各種設定を保存する
     *
     * @param array $data   各種設定のデータ
     * @return void
     */
    public function saveSetting($data);

}
