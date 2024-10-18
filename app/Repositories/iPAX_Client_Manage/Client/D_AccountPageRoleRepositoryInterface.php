<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

interface D_AccountPageRoleRepositoryInterface
{
    /**
     * アカウントIDでページロールを取得
     *
     * @param int $account_id
     * @param string $page_name
     * @param string $role_type
     * @return D_AccountPageRole
     */
    public static function getAccountPageRole(int $account_id, string $page_name, string $role_type);

    /**
     * ページロールを更新または作成
     *
     * @param int $account_id
     * @param string $page_name
     * @param string $role_type
     * @param array $data
     * @return void
     */
    public static function updateOrCreate(int $account_id, string $page_name, string $role_type, array $data);
}
