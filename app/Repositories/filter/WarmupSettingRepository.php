<?php

namespace App\Repositories\filter;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class WarmupSettingRepository implements WarmupSettingRepositoryInterface
{
    const WARMUP_SETTING_COLLECTION = "warmup_setting"; // ウォームアップ設定コレクション名

    /**
     * ウォームアップ設定情報を保存する
     * @param string $client_code  顧客コード
     * @param array  $data         保存データ
     * @return mixed
     */
    public function saveWarmupSetting($client_code, array $data)
    {
        $user = Auth::user();
        $client_id = $user->client_id;
        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
        return DB::connection($db_connection_name)
            ->table(self::WARMUP_SETTING_COLLECTION)
            ->insertGetId($data);
    }

    /**
     * ウォームアップ設定情報を更新する
     * @param string $client_code  顧客コード
     * @param string $id           更新対象のID (_id)
     * @param array  $data         更新データ
     * @return int 更新件数
     */
    public function updateWarmupSetting($client_code, $id, array $data)
    {
        $user = Auth::user();
        $client_id = $user->client_id;
        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
        return DB::connection($db_connection_name)
            ->table(self::WARMUP_SETTING_COLLECTION)
            ->where('_id', $id)
            ->update($data);
    }

    /**
     * ウォームアップ設定情報を削除する
     * @param int    $client_id    顧客ID
     * @param string $client_code  顧客コード
     * @param string $id           削除対象のID (_id)
     * @return int 削除件数
     */
    public function deleteWarmupSetting($client_id, $client_code, $id)
    {
        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
        return DB::connection($db_connection_name)
            ->table(self::WARMUP_SETTING_COLLECTION)
            ->where('_id', $id)
            ->delete();
    }
}
