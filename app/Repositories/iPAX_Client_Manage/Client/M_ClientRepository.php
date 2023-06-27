<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

use App\Models\iPAX_Client_Manage\D_ClientAccount;
use App\Models\iPAX_Client_Manage\M_Client;
use App\Models\iPAX_Client_Manage\M_ClientCode;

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

    /**
     * 有効な顧客データを全て取得する
     * @return object                       M_Client, D_ClientAccountのCollection
     */
    public function getClientManage() {
        $query = M_Client::select('M_Client.client_id as client_id', 'M_Client.client_name as client_name', 'D_ClientAccount.name as account_name', 'D_ClientAccount.email as email', 'D_ClientAccount.id as account_id');

        $query->rightJoin('D_ClientAccount', function ($join) {
            $join->on('M_Client.client_id', '=', 'D_ClientAccount.client_id');
            $join->where('M_Client.client_status', '=', 0);
        });

        // ID順でソート
        $query->orderBy('D_ClientAccount.id', 'asc');

        return $query->get();
    }

    /**
     * 指定された顧客IDの商材利用状況を取得する
     * @param  int      $client_id     顧客ID
     * @return int                     M_Clientのuse_checkmail_admin
     */
    public function getClientUsage($client_id){
        return M_Client::select('use_checkmail_admin')->where('client_id','=',$client_id)->first()->use_checkmail_admin;
    }
}
