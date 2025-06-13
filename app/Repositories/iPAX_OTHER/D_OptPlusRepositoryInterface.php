<?php

namespace App\Repositories\iPAX_OTHER;

interface D_OptPlusRepositoryInterface
{
    /**
     * D_OptPlusテーブルのすべてのレコードを取得する
     *
     * @return array D_OptPlusテーブルのレコード
     */
    public function getAllOptPlus();

    /**
     * ServerNameが指定された管理コードで始まるレコードが存在するかチェックする
     *
     * @param string $client_code 管理コード
     * @return bool 存在する場合はtrue、存在しない場合はfalse
     */
    public function existsWithClientCodePrefix($client_code);

    /**
     * ServerNameが指定された管理コードで始まるレコードを取得する
     *
     * @param string $client_code 管理コード
     * @return array D_OptPlusテーブルのレコード
     */
    public function getByClientCodePrefix($client_code);
}
