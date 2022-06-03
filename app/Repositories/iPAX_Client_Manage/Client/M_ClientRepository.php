<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

use App\Models\iPAX_Client_Manage\M_Client;

class M_ClientRepository implements M_ClientRepositoryInterface
{
    /**
     * 指定された顧客IDの顧客情報を取得する
     * @param  int      $client_id    顧客ID
     * @return object                 M_ClientのCollection
     */
    public function getClient($client_id) {
        return M_Client::find($client_id);
    }

    /**
     * 指定された顧客IDの閲覧IP情報を取得する
     * @param  int      $client_id    顧客ID
     * @return object                 D_ClientAllowIPのCollection
     */
    public function getAllowIp($client_id) {
        return M_Client::find($client_id)->allow_ip;
    }

    /**
     * 指定された顧客IDの顧客コードを取得する
     * @param  int      $client_id    顧客ID
     * @return object                 M_ClientCodeのCollection
     */
    public function getClientCodeList($client_id) {
        return M_Client::find($client_id)->client_code;
    }

}
