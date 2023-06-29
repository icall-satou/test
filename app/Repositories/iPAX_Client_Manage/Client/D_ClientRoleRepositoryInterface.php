<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

interface D_ClientRoleRepositoryInterface
{
    /**
     * 指定されたIDからテーブル情報をIDごとに取得する
     * @param  int   $id                 ID
     * @return array                     D_ClientRoleテーブル1情報
     */
    public static function getClientRole($id);

    /**
     * 指定された顧客コード、商材名から特定の顧客権限を取得する
     * @param  string   $client_code           顧客コード
     * @param  string   $product               各商材名
     * @return int                             特定の顧客権限
     */
    public static function getRoleSpeciCode($client_code,$product);
}
