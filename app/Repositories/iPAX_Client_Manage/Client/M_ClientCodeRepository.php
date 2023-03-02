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

    /**
     * 顧客IDを指定して顧客コードとその名前を取得する
     *
     * @param   int     $client_id      顧客ID
     * @return  array                   顧客コードと名前のデータ
     */
    public function getClientCodeData($client_id)
    {
        $query = M_ClientCode::select('client_code', 'client_code_name');
        $query->where('client_id', '=', $client_id);
        $query->orderBy('client_code', 'asc');

        return $query->get();
    }

    /**
     * 顧客IDを指定して顧客コードプルダウンデータを生成する
     *
     * @param   int     $client_id      顧客ID
     * @return  array                   顧客コードプルダウンデータ
     */
    public function makeClientCodeSel($client_id)
    {
        $client_code_data = $this->getClientCodeData($client_id);
        $client_code_data_sel = [];     // 顧客コードのプルダウンデータ格納用配列

        foreach ($client_code_data as $value) {
            $client_code_data_sel[$value["client_code"]] = $value["client_code"]."(".$value["client_code_name"].")";
        }

        return $client_code_data_sel;
    }

    /**
     * 顧客コードに紐づく設定名を更新する処理
     *
     * @param   array   $data       更新するデータ
     * @return  void
     */
    public function updateClientCodeName($data)
    {
        foreach ($data as $value) {
            $query = M_ClientCode::where('client_id', $value["client_id"]);
            $query->where('client_code', $value["client_code"]);
            $query->update(['client_code_name' => $value["client_code_name"]]);
        }
    }
}
