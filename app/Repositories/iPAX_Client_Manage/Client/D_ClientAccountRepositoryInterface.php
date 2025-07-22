<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

interface D_ClientAccountRepositoryInterface
{
    /**
     * 指定されたIDの権限IDを取得する
     * @param int      $id    ID
     * @return string         D_ClientAccountのrole
     */
    public static function getClientRole($id);

    /**
     * 指定された顧客IDのデータを取得する
     * @param int      $client_id    顧客ID
     * @return array                 D_ClientAccountのデータ
     */
    public static function getClientData($client_id);

    /**
     * 「顧客管理用」のデータを取得する
     * 「ClientAccount」「Client」「ClientCode」のデータを取得
     * IDを指定しない場合は全てのデータを取得
     * @param int      $id            ID
     * @return object                 D_ClientAccount
     */
    public function getClientManage($id = null);

    /**
     * 指定のアカウントを削除する
     * @param int      $id    ID
     * @return void
     */
    public function deleteClientAccount($id);

    /**
     * 指定アカウントの取得
     * @param int $id
     * @return object
     */
    public function getAccount($id);

    /**
     * 複数の指定アカウントの取得
     * @param array $ids アカウントIDの配列
     * @return object
     */
    public function getAccountsByIds(array $ids);

    /**
     * アカウント更新
     * @param array $data
     * @return void
     */
    public function updateAccount($data);
}
