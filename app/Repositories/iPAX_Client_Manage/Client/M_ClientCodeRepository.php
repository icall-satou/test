<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

use App\Models\iPAX_Client_Manage\M_ClientCode;

class M_ClientCodeRepository implements M_ClientCodeRepositoryInterface
{
    const USE_FLAG = 1;     // 各商材を利用中のフラグ

    /**
     * 管理コードを指定することで、顧客IDを取得できるようなデータを生成
     * @return array                 管理コードがキーの顧客IDの配列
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
     * 顧客IDを指定して管理コードとその名前を取得する
     *
     * @param   int     $client_id      顧客ID
     * @return  array                   管理コードと名前のデータ
     */
    public function getClientCodeData($client_id)
    {
        $query = M_ClientCode::select('client_code', 'client_code_name', 'use_delete_bounce');

        $query->where('client_id', '=', $client_id);
        $query->orderBy('client_code', 'asc');

        return $query->get();
    }

    /**
     * 第二引数に指定した商材を利用中の管理コードとその名前のみを取得する
     * $product_column_name に指定したM_ClientCodeテーブルのカラムの値が1のものだけ取得
     *
     * @param   int     $client_id          顧客ID
     * @param   string  $product_column     M_ClientCodeの商材利用状況データを格納しているカラム名
     * @return  array                       管理コードと名前のデータ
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
     * 顧客IDを指定して管理コードプルダウンデータを生成する
     *
     * @param   int     $client_id          顧客ID
     * @param   string  $product_column     管理コード毎に商材の契約を管理している場合は指定してください。
     *                                      M_ClientCodeの各商材契約フラグを管理しているカラム名を入れてください。
     * @return  array                       管理コードプルダウンデータ
     */
    public function makeClientCodeSel($client_id, $product_column = null)
    {
        if ($product_column) {
            $client_code_data = $this->getClientCodeDataOnToContractStatus($client_id, $product_column);
        } else {
            $client_code_data = $this->getClientCodeData($client_id);
        }

        $client_code_data_sel = [];     // 管理コードのプルダウンデータ格納用配列
        foreach ($client_code_data as $value) {
            $client_code_data_sel[$value["client_code"]] = $value["client_code"] . "(" . $value["client_code_name"] . ")";
        }

        return $client_code_data_sel;
    }

    /**
     * 管理コードに紐づく設定名を更新する処理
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
     * 管理コードを指定してAWSクリーニングを使用するかどうかのフラグを取得する
     *
     * @param   string     $cclient_code      管理コード
     * @return  string     AWSクリーニングを使用するかどうかのフラグ
     */
    public function getClientCodeUseAwsCleaning($client_code)
    {
        return M_ClientCode::select('use_awscleaning')->where('client_code', '=', $client_code)->first()->use_awscleaning;
    }

    /**
     * 指定された管理コードの顧客情報を取得する
     * @param  string     $client_code      管理コード
     * @return object     M_ClientCodeのCollection
     */
    public function getClientCode($client_code)
    {
        $query = M_ClientCode::select('use_awscleaning', 'cleaning_server_id', 'sendmail_domain_list')->where('client_code', '=', $client_code);

        return $query->first();
    }

    /**
     * 管理コードを指定して、「バウンスデータ検索」画面の削除権限を取得する
     * AuthServiceProviderで使用
     * @param int $client_id 顧客ID
     * @param string $client_code 管理コード
     * @return bool バウンスデータ検索画面の削除権限
     */
    public static function getDeletePermission($client_id, $client_code)
    {
        // 初期設定として削除権限をfalseにセット
        $delete_permission = false;

        // 指定されたclient_idに紐づく管理コードデータを取得し、
        // client_codeでキー化し、use_delete_bounceのみpluckして配列化
        $client_code_data = M_ClientCode::where('client_id', $client_id)->get()
            ->keyBy('client_code')->pluck('use_delete_bounce', 'client_code')->toArray();

        // 指定されたclient_codeが取得した配列に存在すれば、
        // その値（削除権限）を$delete_permissionにセット
        if (isset($client_code_data[$client_code])) {
            $delete_permission =  (bool)$client_code_data[$client_code];
        }

        // 最終的な削除権限を返却
        return $delete_permission;
    }
}
