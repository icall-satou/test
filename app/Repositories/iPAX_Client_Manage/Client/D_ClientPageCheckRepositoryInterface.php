<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

interface D_ClientPageCheckRepositoryInterface
{
    /**
     * クライアントIDでページチェックを取得
     *
     * @param int $client_id
     * @return object|null
     */
    public static function getByClientId(int $client_id);

    /**
     * ページチェックを更新または作成
     *
     * @param int $client_id
     * @param array $data
     * @return void
     */
    public static function updateOrCreate(int $client_id, array $data);
}
