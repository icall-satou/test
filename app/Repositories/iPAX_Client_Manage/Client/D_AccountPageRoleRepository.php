<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

use App\Models\iPAX_Client_Manage\D_AccountPageRole;

class D_AccountPageRoleRepository implements D_AccountPageRoleRepositoryInterface
{
    /**
     * アカウントIDでページロールを取得
     *
     * @param int $account_id
     * @param string $page_name
     * @param string $role_type
     * @return D_AccountPageRole
     */
    public static function getAccountPageRole(int $account_id, string $page_name, string $role_type)
    {
        return D_AccountPageRole::where('client_account_id', $account_id)
            ->where('page_name', $page_name)
            ->where('role_type', $role_type)
            ->first();
    }

    /**
     * ページロールを更新または作成
     *
     * @param int $account_id
     * @param string $page_name
     * @param string $role_type
     * @param array $data
     * @return void
     */
    public static function updateOrCreate(int $account_id, string $page_name, string $role_type, array $data)
    {
        D_AccountPageRole::updateOrCreate(
            [
                'client_account_id' => $account_id,
                'page_name' => $page_name,
                'role_type' => $role_type
            ],
            $data
        );
    }
}
