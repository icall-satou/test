<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

interface M_ClientRepositoryInterface
{
    /**
     * 指定された顧客IDの顧客情報を取得する
     * @param  int      $client_id    顧客ID
     * @return object                 M_ClientのCollection
     */
    public function getClient($client_id);

    /**
     * 指定された顧客IDの閲覧IP情報を取得する
     * @param  int      $client_id    顧客ID
     * @return object                 D_ClientAllowIPのCollection
     */
    public function getAllowIp($client_id);

    /**
     * 指定された顧客IDの顧客コードを取得する
     * @param  int      $client_id    顧客ID
     * @return object                 M_ClientCodeのCollection
     */
    public function getClientCodeList($client_id);

    /**
     * 有効な顧客データを全て取得する
     * 
     * @return object                 M_Client, D_ClientAccountのCollection
     */
    public function getClientManage();

    /**
     * 指定された顧客IDの商材利用状況を取得する
     * @param  int      $client_id     顧客ID
     * @return int                  M_Clientのuse_checkmail_admin
     */
    public function getClientUsage($client_id);

}
