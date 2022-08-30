<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

interface M_ClientCodeRepositoryInterface
{
    /**
     * 顧客コードを指定することで、顧客IDを取得できるようなデータを生成
     * @return array                 顧客コードがキーの顧客IDの配列
     */
    public function getClientIdFromCode();
}
