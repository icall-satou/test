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
     * 顧客IDを指定して顧客コードプルダウンデータを生成する
     *
     * @param   int     $client_id      顧客ID
     * @return  array                   顧客コードプルダウンデータ
     */
    public function makeClientCodeSel($client_id);

    /**
     * 顧客コードに紐づく設定名を更新する処理
     *
     * @param   array   $data       更新するデータ
     * @return  void
     */
    public function updateClientCodeName($data);
}
