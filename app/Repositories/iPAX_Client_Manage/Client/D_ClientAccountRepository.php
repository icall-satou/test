<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

use App\Models\iPAX_Client_Manage\D_ClientAccount;

class D_ClientAccountRepository implements D_ClientAccountRepositoryInterface
{
    /**
     * 指定された顧客IDの権限IDを取得する
     * @param int      $client_id    顧客ID
     * @return string                D_ClientAccountのrole
     */
    public static function getClientRole($client_id) {
        $query = D_ClientAccount::select('role')->where('client_id','=',$client_id);
        return $query->first()->role;
    }

    /**
     * 指定された顧客IDの顧客名を取得する
     * @param int      $client_id    顧客ID
     * @return string                D_ClientAccountのname
     */
    public static function getClientName($client_id){
        $query = D_ClientAccount::select('name')->where('client_id','=',$client_id);
        return $query->get();
    }
}
