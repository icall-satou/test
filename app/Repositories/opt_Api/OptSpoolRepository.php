<?php

namespace App\Repositories\opt_Api;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OptSpoolRepository implements OptSpoolRepositoryInterface
{
    /**
     * 指定された管理コードのsendmailcmdキャリアカウントを取得する
     * @param string   $client_code    管理コード
     * @return array|string            キャリアごとのカウント結果または、エラーメッセージ
     */
    public static function getSendmailcmdCarrierCount($client_code)
    {
        $client_id = Auth::user()->client_id;
        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
        $wan_ip = config('database.connections.' . $db_connection_name . '.wan_ip') ?? '';
        $spool_data = [];
        $result = [];

        try {
            // APIを呼び出す
            $response = Http::get('http://' . $wan_ip . '/api/get_sendmailcmd_carrier_count.php');
            $data = $response->json();

            if ($response->successful()) {
                if (isset($data['status']) && $data['status'] === 'success') {
                    // 成功時の処理
                    $spool_data = $data['data'];
                } else {
                    throw new \Exception($data['message']);
                }
            } else {
                throw new \Exception('APIリクエストに失敗しました');
            }

            // 定数のキャリアに存在しないものはotherとする
            foreach ($spool_data as $carrier => $count) {
                if (in_array($carrier, config('const.CARRIER_LIST'))) {
                    $result[$carrier] = ($result[$carrier] ?? 0) + $count;
                } else {
                    $result['other'] = ($result['other'] ?? 0) + $count;
                }
            }
            return $result;
        } catch (\Exception $e) {
            $error = $e->getMessage();
            Log::error($e); // laravel.logへのエラーログ出力
            return $error;
        }
    }

    /**
     * 削除中ロックファイル存在チェック
     * @param string   $client_code    管理コード
     * @return string|null             ロックファイル内のキャリア名
     */
    public static function checkDeleteLockFile($client_code)
    {
        $client_id = Auth::user()->client_id;
        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
        $wan_ip = config('database.connections.' . $db_connection_name . '.wan_ip');

        try {
            // APIを呼び出す
            $response = Http::get('http://' . $wan_ip . '/api/check_delete_sendmailcmd_spool_lock.php');

            $data = $response->json();

            if ($response->successful()) {
                if (isset($data['status']) && $data['status'] === 'success') {
                    // 成功レスポンス
                    if (isset($data['carrier']) && !empty($data['carrier'])) {
                        // ロックファイル内のキャリア名を返す
                        return $data['carrier'];
                    } else {
                        // ロックファイルがない場合
                        return '';
                    }
                } else {
                    throw new \Exception($data['message'] ?? '例外');
                }
            } else {
                throw new \Exception('APIリクエストが失敗しました');
            }
        } catch (\Exception $e) {
            Log::error($e); // laravel.logへのエラーログ出力
            return null;
        }
    }

    /**
     * キャリアごとの、sendmailcmd、spoolの送信ファイルを削除するロックファイルを生成
     * @param string   $client_code    管理コード
     * @param string   $carrier        キャリア名
     * @return bool                    ロックファイル生成に成功したかどうか
     */
    public static function deleteSendmailcmdSpool($client_code, $carrier)
    {
        $client_id = Auth::user()->client_id;
        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
        $wan_ip = config('database.connections.' . $db_connection_name . '.wan_ip');

        try {
            // APIを呼び出す
            $response = Http::asForm()->post('http://' . $wan_ip . '/api/create_delete_sendmailcmd_spool_lock.php', [
                'carrier' => $carrier
            ]);

            $data = $response->json();

            if ($response->successful()) {
                if (isset($data['status']) && $data['status'] === 'success') {
                    // 成功時の処理
                    return true;
                } else {
                    throw new \Exception($data['message'] ?? '例外');
                }
            } else {
                throw new \Exception('APIリクエストが失敗しました');
            }
        } catch (\Exception $e) {
            Log::error($e); // laravel.logへのエラーログ出力
            return false;
        }
    }
}
