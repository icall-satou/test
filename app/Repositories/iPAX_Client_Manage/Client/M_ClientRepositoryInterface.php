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
     * 指定された顧客IDの顧客情報と管理コード情報を取得する
     * @param  int      $client_id    顧客ID
     * @return object                 M_Client, M_ClientCodeのCollection
     */
    public function getClientInfo($client_id);

    /**
     * 有効な顧客データを全て取得する
     * @return object                 M_Client, D_ClientAccountのCollection
     */
    public function getClientManage();

    /**
     * 指定された顧客IDと紐づく「D_ClientAccount」「D_AccountPageRole」「D_ClientPageCheck」を取得する
     * @param  int      $client_id    顧客ID
     * @return object   M_Client, D_ClientAccount, D_AccountPageRole, D_ClientPageCheckのCollection
     */
    public function getAccountPageRole($client_id);

    /**
     * 全ての顧客と紐づくアカウントを取得する
     * @return object   M_Client, D_ClientAccountのCollection
     */
    public function getClientAndAccount();

    /**
     * OPT+/MAIL+を利用している顧客を取得する
     * トライアルでも有効であれば取得する
     * @return object   M_ClientのCollection
     */
    public function getOptMailClientList();
}
