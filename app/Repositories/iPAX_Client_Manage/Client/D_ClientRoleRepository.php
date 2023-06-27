<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

use App\Models\iPAX_Client_Manage\D_ClientRole;

class D_ClientRoleRepository implements D_ClientRoleRepositoryInterface
{
    /**
     * 指定された商材名からテーブル情報を商材名ごとに取得する
     * @param  string  $product          各商材名
     * @return array                     D_ClientRoleテーブル全情報
     */
    public static function getClientRole($product) {
        $query = D_ClientRole::where('product_name','=',$product)->get();
        return $query;
    }

    /**
     * 指定された顧客コード、商材名から特定の顧客権限を取得する
     * @param  string   $client_code           顧客コード
     * @param  string   $product               各商材名
     * @return int                             特定の顧客権限
     */
    public static function getRoleSpeciCode($client_code,$product){
        $query = D_ClientRole::select('client_role')->where([['client_code','=',$client_code],['product_name','=',$product]])->first();
        return $query;
    }
}
