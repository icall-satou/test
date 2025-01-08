<?php

namespace App\Repositories\iPAX_DBReference;

interface DBReference_M_ClientCodeRepositoryInterface
{
    /**
     * 指定された管理コードのデータを取得する
     *
     * @param  string $client_code  : 管理コード
     * @return object
     */
    public function getClientCodeData($client_code);
}