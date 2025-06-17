<?php

namespace App\Repositories\filter;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

/**
 * MongoDBのウォームアップキュー情報を操作するリポジトリ
 */

class WarmupQueueRepository implements WarmupQueueRepositoryInterface
{
    const WARMUP_QUEUE_COLLECTION = "warmup_queue"; // ウォームアップキューコレクション名

    /**
     * ウォームアップキュー情報を保存する
     * @param string $client_code  顧客コード
     * @param array  $data         保存データ
     * @return mixed
     */
    public function saveWarmupQueue($client_code, array $data)
    {
        $user = Auth::user();
        $client_id = $user->client_id;
        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
        return DB::connection($db_connection_name)
            ->table(self::WARMUP_QUEUE_COLLECTION)
            ->insert($data);
    }

    /**
     * ウォームアップキュー情報を更新する
     * @param string $client_code  顧客コード
     * @param string $id           更新対象のID (_id)
     * @param array  $data         更新データ
     * @return int 更新件数
     */
    public function updateWarmupQueue($client_code, $id, array $data)
    {
        $user = Auth::user();
        $client_id = $user->client_id;
        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
        return DB::connection($db_connection_name)
            ->table(self::WARMUP_QUEUE_COLLECTION)
            ->where('_id', $id)
            ->update($data);
    }

    /**
     * ウォームアップキュー情報を削除する
     * @param string $client_code  顧客コード
     * @param int    $client_id    顧客ID
     * @param string $warmup_id    ウォームアップ設定ID (_id)
     * @return int 削除件数
     */
    public function deleteWarmupQueue($client_id, $client_code, $warmup_id)
    {
        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
        return DB::connection($db_connection_name)
            ->table(self::WARMUP_QUEUE_COLLECTION)
            ->where('warmup_id', $warmup_id)
            ->delete();
    }
}
