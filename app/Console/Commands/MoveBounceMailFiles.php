<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\RocketChatService;
use Illuminate\Support\Facades\File;

class MoveBounceMailFiles extends Command
{
    // コマンドの名前
    protected $signature = 'command:MoveBounceMailFiles';
    // コマンドの説明
    protected $description = '[iPAX-Admin] 未読バウンスメールを既読ディレクトリへ移動し、ロケチャ通知を行うタスク（10分間隔実行）';

    // ロケチャ通知チャンネルID
    private const CHANNEL_ID = 2;

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $log_file = config('const.LOG_FILE_DIR_NOTIFICATION_SELECT') . date('Ymd') . ' move_bounce_mail_files.log';

        try {
            // 未読ディレクトリ、既読ディレクトリ
            $now_dir = config('const.BOUNCE_MAIL_BOX_NOW_DIR');
            $cur_dir = config('const.BOUNCE_MAIL_BOX_CUR_DIR');

            // ディレクトリ存在確認
            if (!is_dir($now_dir) || !is_dir($cur_dir)) {
                File::append($log_file, 'ディレクトリが存在しません: now=' . $now_dir . ', cur=' . $cur_dir . PHP_EOL);
                return;
            }

            // 未読ディレクトリ内のファイル取得（ドット除外）
            $files = array_diff(scandir($now_dir), ['.', '..']);

            if (empty($files)) {
                // 移動対象なし
                return;
            }

            $move_flag = false; // バウンスメール移動フラグ

            foreach ($files as $file) {
                $from = $now_dir . $file;
                $to   = $cur_dir . $file;

                if (!is_file($from)) {
                    continue;
                }

                // ファイル移動
                if (rename($from, $to)) {
                    $move_flag = true;
                } else {
                    File::append($log_file, 'ファイル移動失敗: ' . $from . ' → ' . $to . PHP_EOL);
                }
            }

            if ($move_flag) {
                // ロケチャ通知メッセージ
                $msg = str_replace('[MAIL_ADDRESS]', config('const.NOTICE_MAIL_ADDRESS'), config('const.MOVE_BOUNCE_MAIL_FILES_MESSAGE'));

                // RocketChatService で通知
                app(RocketChatService::class)->sendToChat($msg, self::CHANNEL_ID);
            }

            return;
        } catch (\Exception $e) {
            File::append($log_file, 'MoveBounceMailFiles: ' . $e->getMessage() . PHP_EOL);
            return;
        }
    }
}
