<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

use App\Models\iPAX_Client_Manage\D_ClientAccount;

class D_ClientAccountRepository implements D_ClientAccountRepositoryInterface
{
    /**
     * 指定された顧客IDの権限IDを取得する
     * @param int      $client_id    顧客ID
     * @return string                D_ClientAccountのrole
     */
    public static function getClientRole($client_id) {
        $query = D_ClientAccount::select('role')->where('client_id','=',$client_id);
        return $query->first()->role;
    }

    /**
     * 指定された顧客IDのデータを取得する
     * @param int      $client_id    顧客ID
     * @return array                 D_ClientAccountのデータ
     */
    public static function getClientData($client_id){
        $query = D_ClientAccount::where('client_id','=',$client_id);
        return $query->get();
    }

	/**
	 * 指定された顧客IDの「id」カラムを取得する
	 * @param  int    $client_id     顧客ID
	 * @return int                   D_ClientAccountのid
	 */
	public static function getClientId($client_id){
		$query = D_ClientAccount::select('id')->where('client_id','=',$client_id)->first();
		return $query;
	}
}
