<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

use App\Models\iPAX_Client_Manage\M_ClientCode;

class M_ClientCodeRepository implements M_ClientCodeRepositoryInterface
{
    const USE_FLAG = 1;     // 各商材を利用中のフラグ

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
     * 第二引数に指定した商材を利用中の顧客コードとその名前のみを取得する
     * $product_column_name に指定したM_ClientCodeテーブルのカラムの値が1のものだけ取得
     *
     * @param   int     $client_id          顧客ID
     * @param   string  $product_column     M_ClientCodeの商材利用状況データを格納しているカラム名
     * @return  array                       顧客コードと名前のデータ
     */
    public function getClientCodeDataOnToContractStatus($client_id, $product_column)
    {
        $query = M_ClientCode::select('client_code', 'client_code_name');

        $query->where('client_id', '=', $client_id);
        $query->where($product_column, '=', self::USE_FLAG);
        $query->orderBy('client_code', 'asc');

        return $query->get();
    }

    /**
     * 顧客IDを指定して顧客コードプルダウンデータを生成する
     *
     * @param   int     $client_id          顧客ID
     * @param   string  $product_column     顧客コード毎に商材の契約を管理している場合は指定してください。
     *                                      M_ClientCodeの各商材契約フラグを管理しているカラム名を入れてください。
     * @return  array                       顧客コードプルダウンデータ
     */
    public function makeClientCodeSel($client_id, $product_column = null)
    {
        if ($product_column) {
            $client_code_data = $this->getClientCodeDataOnToContractStatus($client_id, $product_column);
        } else {
            $client_code_data = $this->getClientCodeData($client_id);
        }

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

    /**
     * 顧客コードを指定してAWSクリーニングを使用するかどうかのフラグを取得する
     *
     * @param   string     $cclient_code      顧客コード
     * @return  string     AWSクリーニングを使用するかどうかのフラグ
     */
    public function getClientCodeUseAwsCleaning($client_code)
    {
        return M_ClientCode::select('use_awscleaning')->where('client_code','=',$client_code)->first()->use_awscleaning;
    }

    /**
     * 指定された顧客コードの顧客情報を取得する
     * @param  string     $client_code      顧客コード
     * @return object     M_ClientCodeのCollection
     */
    public function getClientCode($client_code) {
        $query = M_ClientCode::select('use_awscleaning', 'cleaning_server_id', 'sendmail_domain_list')->where('client_code', '=', $client_code);

        return $query->first();
    }
}
