<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

use App\Models\iPAX_Client_Manage\M_ClientCode;

class M_ClientCodeRepository implements M_ClientCodeRepositoryInterface
{
    /**
     * 顧客コードを指定することで、顧客IDを取得できるようなデータを生成
     * @return array                 顧客コードがキーの顧客IDの配列
     */
    public function getClientIdFromCode()
    {
        $client_code_all_list = M_ClientCode::all();
        $client_id_from_code = [];
        foreach ($client_code_all_list as $value) {
            $client_id_from_code[$value["client_code"]] = $value["client_id"];
        }

        return $client_id_from_code;
    }
}
