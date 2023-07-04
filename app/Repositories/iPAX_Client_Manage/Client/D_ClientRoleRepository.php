<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

use App\Models\iPAX_Client_Manage\D_ClientRole;

class D_ClientRoleRepository implements D_ClientRoleRepositoryInterface
{
    /**
     * 指定されたIDからテーブル情報をIDごとに取得する
     * @param  int   $id                 ID
     * @return array                     D_ClientRoleテーブル情報
     */
    public static function getClientRole($id) {
        $query = D_ClientRole::where('client_account_id','=',$id)->first();
        return $query;
    }

	/**
	 * 結合したD_ClientRoleとD_ClientAccountのテーブルから指定された顧客IDのデータを取得する
	 * @param  int   $client_id           顧客ID
	 * @return array                      結合したD_ClientRoleとD_ClientAccountのテーブル情報
	 */
	public static function getBondClientData($client_id) {
		$query = D_ClientRole::join('D_ClientAccount','D_ClientAccount.id','=','D_ClientRole.client_account_id')->where('D_ClientAccount.client_id','=',$client_id)->get();
		return $query;
	}
}
