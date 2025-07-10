<?php

namespace App\Repositories\opt_Api;

interface OptSpoolRepositoryInterface
{
    /**
     * 指定されたクライアントコードのsendmailcmdキャリアカウントを取得する
     * @param string   $client_code    クライアントコード
     * @return array|string            キャリアごとのカウント結果または、エラーメッセージ
     */
    public static function getSendmailcmdCarrierCount($client_code);

    /**
     * 削除中ロックファイル存在チェック
     * @param string   $client_code    管理コード
     * @return string|null             ロックファイル内のキャリア名
     */
    public static function checkDeleteLockFile($client_code);

    /**
     * キャリアごとの、sendmailcmd、spoolの送信ファイルを削除するロックファイルを生成
     * @param string   $client_code    管理コード
     * @param string   $carrier        キャリア名
     * @return bool                    ロックファイル生成に成功したかどうか
     */
    public static function deleteSendmailcmdSpool($client_code, $carrier);
}
