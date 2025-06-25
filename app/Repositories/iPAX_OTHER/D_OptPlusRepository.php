<?php

namespace App\Repositories\iPAX_OTHER;

use App\Models\iPAX_OTHER\D_OptPlus;

class D_OptPlusRepository implements D_OptPlusRepositoryInterface
{
    /**
     * D_OptPlusテーブルのすべてのレコードを取得する
     *
     * @return array D_OptPlusテーブルのレコード
     */
    public function getAllOptPlus()
    {
        return D_OptPlus::all();
    }

    /**
     * ServerNameが指定された管理コードで始まるレコードが存在するかチェックする
     *
     * @param string $client_code 管理コード
     * @return bool 存在する場合はtrue、存在しない場合はfalse
     */
    public function existsWithClientCodePrefix($client_code)
    {
        return D_OptPlus::where('ServerName', 'like', $client_code . '%')->exists();
    }

    /**
     * ServerNameが指定された管理コードで始まるレコードを取得する
     *
     * @param string $client_code 管理コード
     * @return array D_OptPlusテーブルのレコード
     */
    public function getByClientCodePrefix($client_code)
    {
        return D_OptPlus::where('ServerName', 'like', $client_code . '%')->get();
    }
}
