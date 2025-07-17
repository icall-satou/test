<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class DeleteBounceMailCurFiles extends Command
{
    // コマンドの名前
    protected $signature = 'command:DeleteBounceMailCurFiles';
    // コマンドの説明
    protected $description = '[iPAX-Admin] バウンスメール既読ディレクトリのファイルを7日より前のものを削除するタスク';

    /**
     * cronでnotice ユーザーで実行想定
     *
     * @return void
     */
    public function handle()
    {
        $log_file = config('const.LOG_FILE_DIR_NOTIFICATION_SELECT') . date('Ymd') . ' delete_bounce_mail_cur_files.log';

        try {
            // 既読ディレクトリ
            $cur_dir = config('const.BOUNCE_MAIL_BOX_CUR_DIR');

            // ディレクトリ存在確認
            if (!is_dir($cur_dir)) {
                File::append($log_file, 'ディレクトリが存在しません: ' . $cur_dir . PHP_EOL);
                return;
            }

            // 削除対象閾値
            $threshold = strtotime('-' . config('const.DELETE_BOUNCE_MAIL_CUR_FILES_DAYS') . ' days');

            // ディレクトリ直下のファイルを取得
            $files = array_diff(scandir($cur_dir), ['.', '..']);

            foreach ($files as $file) {
                $path = $cur_dir . $file;
                if (!is_file($path)) {
                    continue;
                }

                if (filemtime($path) < $threshold) {
                    // 失敗時でもログに書き込む
                    if (!unlink($path)) {
                        File::append($log_file, 'ファイル削除失敗: ' . $path . PHP_EOL);
                    }
                }
            }
        } catch (\Exception $e) {
            // ログファイルにエラーを書き込む
            File::append($log_file, 'DeleteBounceMailCurFiles: ' . $e->getMessage() . PHP_EOL);
        }
    }
}
