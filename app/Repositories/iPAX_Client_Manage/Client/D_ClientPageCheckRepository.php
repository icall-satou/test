<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

use App\Models\iPAX_Client_Manage\D_ClientPageCheck;

class D_ClientPageCheckRepository implements D_ClientPageCheckRepositoryInterface
{
    /**
     * クライアントIDでページチェックを取得
     *
     * @param int $client_id
     * @return object|null
     */
    public static function getByClientId(int $client_id)
    {
        return D_ClientPageCheck::where('client_id', $client_id)->first();
    }

    /**
     * ページチェックを更新または作成
     * dataはconfig('const.CLIENT_PAGE_CHECK_FLAG_COLUMN_LIST')のキーを指定する
     *
     * @param int $client_id
     * @param array $data
     * @return void
     */
    public static function updateOrCreate(int $client_id, array $data)
    {
        D_ClientPageCheck::updateOrCreate(
            ['client_id' => $client_id],
            $data
        );
    }
}
