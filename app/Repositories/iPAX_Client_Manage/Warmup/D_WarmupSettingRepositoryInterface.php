<?php

namespace App\Repositories\iPAX_Client_Manage\Warmup;

/**
 * ウォームアップ設定データリポジトリインターフェース
 */
interface D_WarmupSettingRepositoryInterface
{
    /**
     * 検索条件に合致するウォームアップ設定情報を取得する
     * @param  int $display_count 表示件数
     * @param  array $where_param 検索条件
     * @param  int $page_number ページ番号（オプション）
     * @return App\Models\iPAX_Client_Manage\D_WarmupSetting ウォームアップ設定情報
     */
    public function getWarmupSettingDataBySearchFormForDataTable($display_count, $where_param, $page_number = null);

    /**
     * 指定されたFROMアドレス（ローカルパート + ドメイン）とステータスに完全一致する設定を取得する
     * @param  string $local_part    ローカルパート（完全一致）
     * @param  string $from_domain   Fromドメイン（完全一致）
     * @param  array  $status_list   ステータスリスト
     * @return \Illuminate\Database\Eloquent\Collection ウォームアップ設定情報
     */
    public function findExactFromAddressAndStatus($local_part, $from_domain, array $status_list = []);

    /**
     * ウォームアップ設定情報の登録
     * @param   array   $data   登録データ
     * @return  int             登録ID
     */
    public function store($data);

    /**
     * ウォームアップ設定情報の中止
     * @param   int     $id     中止対象のID
     * @return  int             中止したレコード数
     */
    public function stop($id);

    /**
     * ウォームアップ設定情報の削除
     * @param   int     $id     削除対象のID
     * @return  int             削除したレコード数
     */
    public function delete($id);

    /**
     * IDからウォームアップ設定情報を取得
     *
     * @param int $id
     * @return \App\Models\iPAX_Client_Manage\D_WarmupSetting|null
     */
    public function getById($id);

    /**
     * MongoDB IDからウォームアップ設定情報を取得
     *
     * @param string $client_code 顧客コード
     * @param string $mongo_id MongoDB ID
     * @return \App\Models\iPAX_Client_Manage\D_WarmupSetting|null
     */
    public function getByMongoId($client_code, $mongo_id);

    /**
     * 複数のウォームアップ設定情報のステータスを一括更新する
     *
     * @param array $mongo_ids MongoDB ID 配列
     * @param array $data 更新データ
     * @return int 更新したレコード数
     */
    public function updateByMongoIds(array $mongo_ids, array $data);
}
