<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

interface D_ClientAccountRepositoryInterface
{
    /**
     * 指定された顧客IDの権限IDを取得する
     * @param int      $client_id    顧客ID
     * @return string                D_ClientAccountのrole
     */
    public static function getClientRole($client_id);

    /**
     * 指定された顧客IDの顧客名を取得する
     * @param int      $client_id    顧客ID
     * @return string                D_ClientAccountのname
     */
    public static function getClientName($client_id);
}
