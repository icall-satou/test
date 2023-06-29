<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

interface D_ClientAccountRepositoryInterface
{
    /**
     * 指定された顧客IDの権限IDを取得する
     * @param int      $client_id    顧客ID
     * @return string                D_ClientAccountのrole
     */
    public static function getClientRole($client_id);

    /**
     * 指定された顧客IDのデータを取得する
     * @param int      $client_id    顧客ID
     * @return array                 D_ClientAccountのデータ
     */
    public static function getClientData($client_id);

	/**
	 * 指定された顧客IDの「id」カラムを取得する
	 * @param  int    $client_id     顧客ID
	 * @return int                   D_ClientAccountのid
	 */
	public static function getClientId($client_id);
}
