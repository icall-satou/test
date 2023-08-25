<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

interface D_ClientAccountRepositoryInterface
{
    /**
     * 指定されたIDの権限IDを取得する
     * @param int      $id    ID
     * @return string         D_ClientAccountのrole
     */
    public static function getClientRole($id);

    /**
     * 指定された顧客IDのデータを取得する
     * @param int      $client_id    顧客ID
     * @return array                 D_ClientAccountのデータ
     */
    public static function getClientData($client_id);
}
