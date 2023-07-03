<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

use App\Models\iPAX_Client_Manage\D_ClientRole;

class D_ClientRoleRepository implements D_ClientRoleRepositoryInterface
{
    /**
     * 指定されたIDからテーブル情報をIDごとに取得する
     * @param  int   $id                 ID
     * @return array                     D_ClientRoleテーブル1情報
     */
    public static function getClientRole($id) {
        $query = D_ClientRole::where('client_account_id','=',$id)->first();
        return $query;
    }
}
