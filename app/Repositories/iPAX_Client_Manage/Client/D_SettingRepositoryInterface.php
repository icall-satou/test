<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

interface D_SettingRepositoryInterface
{
    /**
     * 保存済みの各種設定データを取得
     *
     * @param int $client_id
     * @return void
     */
    public function getSetting($client_id);

    /**
     * 各種設定を保存する
     *
     * @param array $data   各種設定のデータ
     * @return void
     */
    public function saveSetting($data);

}
