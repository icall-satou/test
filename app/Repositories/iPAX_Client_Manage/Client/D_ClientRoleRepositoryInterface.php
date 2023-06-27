<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

interface D_ClientRoleRepositoryInterface
{
    /**
     * 指定された顧客IDと顧客コードから権限を取得する
     * @param  string $product          各商材名
     * @return int                      D_ClientRoleのclient_role
     */
    public static function getClientRole($product);

    /**
     * 指定された顧客コード、商材名から特定の顧客権限を取得する
     * @param  string   $client_code           顧客コード
     * @param  string   $product               各商材名
     * @return int                             特定の顧客権限
     */
    public static function getRoleSpeciCode($client_code,$product);
}
