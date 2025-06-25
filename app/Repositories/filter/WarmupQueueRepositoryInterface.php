<?php

namespace App\Repositories\filter;

/**
 * ウォームアップキューコレクションのリポジトリインターフェース
 */
interface WarmupQueueRepositoryInterface
{
    /**
     * ウォームアップキュー情報を保存する
     * @param string $client_code  顧客コード
     * @param array  $data         保存データ
     * @return mixed
     */
    public function saveWarmupQueue($client_code, array $data);

    /**
     * ウォームアップキュー情報を更新する
     * @param string $client_code  顧客コード
     * @param string $warmup_id    ウォームアップ設定ID (_id)
     * @param array  $data         更新データ
     * @return int 更新件数
     */
    public function updateWarmupQueue($client_code, $warmup_id, array $data);

    /**
     * ウォームアップキュー情報を削除する
     * @param int    $client_id    顧客ID
     * @param string $client_code  顧客コード
     * @param string $warmup_id    ウォームアップ設定ID (_id)
     * @return int 削除件数
     */
    public function deleteWarmupQueue($client_id, $client_code, $warmup_id);
}
