<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

use App\Models\iPAX_Client_Manage\D_ClientAccount;

class D_ClientAccountRepository implements D_ClientAccountRepositoryInterface
{
    /**
     * 指定されたIDの権限IDを取得する
     * @param int      $id    ID
     * @return string         D_ClientAccountのrole
     */
    public static function getClientRole($id) {
        $query = D_ClientAccount::select('role')->where('id','=',$id);
        return $query->first()->role;
    }

    /**
     * 指定された顧客IDのデータを取得する
     * @param int      $client_id    顧客ID
     * @return array                 D_ClientAccountのデータ
     */
    public static function getClientData($client_id){
        $query = D_ClientAccount::where('client_id','=',$client_id);
        return $query->get();
    }
}