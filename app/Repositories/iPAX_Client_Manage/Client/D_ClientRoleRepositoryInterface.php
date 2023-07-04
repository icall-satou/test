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

	/**
	 * 結合したD_ClientRoleとD_ClientAccountのテーブルから指定された顧客IDのデータを取得する
	 * @param  int   $client_id           顧客ID
	 * @return array                      結合したD_ClientRoleとD_ClientAccountのテーブル情報
	 */
	public static function getBondClientData($client_id);
}
