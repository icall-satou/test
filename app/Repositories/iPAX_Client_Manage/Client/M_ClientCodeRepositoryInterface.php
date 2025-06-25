<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

interface M_ClientCodeRepositoryInterface
{
    /**
     * 全ての管理コードとそのクライアントIDを取得する
     *
     * @return  array   クライアントIDと管理コードのデータ
     */
    public function getAllClientCodes();

    /**
     * 顧客IDを指定して管理コードとその名前を取得する
     *
     * @param   int     $client_id      顧客ID
     * @return  array                   管理コードと名前のデータ
     */
    public function getClientCodeData($client_id);

    /**
     * 第二引数に指定した商材を利用中の管理コードとその名前のみを取得する
     * $product_column_name に指定したM_ClientCodeテーブルのカラムの値が1のものだけ取得
     *
     * @param   int     $client_id          顧客ID
     * @param   string  $product_column     M_ClientCodeの商材利用状況データを格納しているカラム名
     * @return  array                       管理コードと名前のデータ
     */
    public function getClientCodeDataOnToContractStatus($client_id, $product_column);

    /**
     * 顧客IDを指定して顧客コードプルダウンデータを生成する
     *
     * @param   int     $client_id          顧客ID
     * @param   string  $product_column     顧客コード毎に商材の契約を管理している場合は指定してください。
     *                                      M_ClientCodeの各商材契約フラグを管理しているカラム名を入れてください。
     * @return  array                       顧客コードプルダウンデータ
     */
    public static function makeClientCodeSel($client_id, $product_column = null);

    /**
     * 管理コードのデータを一括更新 & 顧客の画面遷移時の管理コード維持フラグを更新する
     *
     * @param   int     $client_id          顧客ID
     * @param   array   $data               管理コード名の配列
     * @param   bool    $keep_screen_client_code 画面遷移時の管理コード維持フラグ
     * @return  bool                       更新に成功したかどうか
     */
    public function updateClientCode($client_id, $data, $keep_screen_client_code);

    /**
     * 管理コードを指定してAWSクリーニングを使用するかどうかのフラグを取得する
     *
     * @param   string     $cclient_code      管理コード
     * @return  string     AWSクリーニングを使用するかどうかのフラグ
     */
    public function getClientCodeUseAwsCleaning($client_code);

    /**
     * 指定された管理コードの顧客情報を取得する
     * @param  int     $client_id      顧客ID
     * @param  string     $client_code      管理コード
     * @return object     M_ClientCodeのCollection
     */
    public function getClientCode($client_id, $client_code);

    /**
     * 管理コードを指定して、「バウンスデータ検索」画面の削除権限を取得する
     * AuthServiceProviderで使用
     * @param   int       $client_id        顧客ID
     * @param  string     $client_code      管理コード
     * @return  bool                        バウンスデータ検索画面の削除権限
     */
    public static function getDeletePermission($client_id, $client_code);
}
