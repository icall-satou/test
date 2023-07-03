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
}
