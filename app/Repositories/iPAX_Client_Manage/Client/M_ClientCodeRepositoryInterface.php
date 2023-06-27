<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

interface M_ClientCodeRepositoryInterface
{
    /**
     * 顧客コードを指定することで、顧客IDを取得できるようなデータを生成
     * @return array                 顧客コードがキーの顧客IDの配列
     */
    public function getClientIdFromCode();

    /**
     * 顧客IDを指定して顧客コードとその名前を取得する
     *
     * @param   int     $client_id      顧客ID
     * @return  array                   顧客コードと名前のデータ
     */
    public function getClientCodeData($client_id);

    /**
     * 第二引数に指定した商材を利用中の顧客コードとその名前のみを取得する
     * $product_column_name に指定したM_ClientCodeテーブルのカラムの値が1のものだけ取得
     *
     * @param   int     $client_id          顧客ID
     * @param   string  $product_column     M_ClientCodeの商材利用状況データを格納しているカラム名
     * @return  array                       顧客コードと名前のデータ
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
    public function makeClientCodeSel($client_id, $product_column = null);

    /**
     * 顧客コードに紐づく設定名を更新する処理
     *
     * @param   array   $data       更新するデータ
     * @return  void
     */
    public function updateClientCodeName($data);

	/**
     * 指定した顧客コードのCHECK+利用状況を取得する
     * @param   string   $client_code    顧客コード
     * @param   string   $product_column M_ClientCodeの商材利用状況データを格納しているカラム名
     * @return int                       M_ClientCodeの商材利用状況
     */
    public function getClientUsage($client_code,$product_column);
}
