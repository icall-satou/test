<?php

namespace App\Repositories\filter;

/**
 * MongoDBのウォームアップ設定コレクションのリポジトリインターフェース
 */
interface WarmupSettingRepositoryInterface
{
    /**
     * ウォームアップ設定情報を保存する
     * @param string $client_code  顧客コード
     * @param array  $data         保存データ
     * @return mixed
     */
    public function saveWarmupSetting($client_code, array $data);

    /**
     * ウォームアップ設定情報を更新する
     * @param string $client_code  顧客コード
     * @param string $id           更新対象のID (_id)
     * @param array  $data         更新データ
     * @return int 更新件数
     */
    public function updateWarmupSetting($client_code, $id, array $data);

    /**
     * ウォームアップ設定情報を削除する
     * @param int    $client_id    顧客ID
     * @param string $client_code  顧客コード
     * @param string $id           削除対象のID (_id)
     * @return int 削除件数
     */
    public function deleteWarmupSetting($client_id, $client_code, $id);
}
