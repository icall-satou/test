<?php

namespace App\Repositories\filter;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TransferSendSettingRepository implements TransferSendSettingRepositoryInterface
{
    const CONNECTION_BASE_NORMAL = "transfer_send_setting"; //接続するコレクション名ベース

    /**
     * 該当顧客の転送フラグ状態をチェックする
     * 全キャリアをチェックして1つでもtransfer_flagがtrueならtrueを返す
     *
     * @param   string $client_code     顧客コード
     * @return  bool                    転送フラグの状態（true：転送機能有効、false：転送機能無効）
     */
    public function hasTransferFlag($client_code)
    {
        $user = Auth::user();
        $client_id = $user->client_id;
        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;

        try {
            // 顧客ID、顧客コードに合わせて新規DB接続
            $connection = DB::connection($db_connection_name);

            // 一回のクエリで転送フラグがtrueのレコードがあるか確認
            $has_transfer = $connection->table(self::CONNECTION_BASE_NORMAL)
                ->where('transfer_flag', true)
                ->whereIn('carrier', config('const.CARRIER_LIST'))
                ->exists();

            return $has_transfer;
        } catch (\Exception $e) {
            // エラーが発生した場合はfalseを返す
            return false;
        }
    }

    /**
     * キャリア別の転送設定状態を取得する
     *
     * @param   string $client_code     顧客コード
     * @return  array                   キャリア別の転送設定状態の配列
     */
    public function getCarrierTransferSettings($client_code)
    {
        $user = Auth::user();
        $client_id = $user->client_id;
        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;

        try {
            // 顧客ID、顧客コードに合わせて新規DB接続
            $connection = DB::connection($db_connection_name);

            // テーブルの全レコードを取得
            $settings = $connection->table(self::CONNECTION_BASE_NORMAL)->get();

            return $settings;
        } catch (\Exception $e) {
            // エラーが発生した場合は空の配列を返す
            return [];
        }
    }

    /**
     * 指定したキャリアの転送を手動停止する
     *
     * @param   string $client_code     顧客コード
     * @param   string $carrier         キャリア
     * @return  bool                    処理結果（true：成功、false：失敗）
     */
    public function stopCarrierTransfer($client_code, $carrier)
    {
        $user = Auth::user();
        $client_id = $user->client_id;
        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
        $now = Carbon::now()->format('Y-m-d H:i:s');

        try {
            // 顧客ID、顧客コードに合わせて新規DB接続
            $connection = DB::connection($db_connection_name);

            // 転送設定を更新
            $result = $connection->table(self::CONNECTION_BASE_NORMAL)
                ->where('carrier', $carrier)
                ->update([
                    'transfer_manual_stop_date' => $now,
                    'transfer_send_end_date' => null
                ]);

            return $result > 0;
        } catch (\Exception $e) {
            // エラーが発生した場合はfalseを返す
            return false;
        }
    }
}
