<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class DeleteLogFiles extends Command
{
    // コマンドの名前
    protected $signature = 'command:DeleteLogFiles';
    // コマンドの説明
    protected $description = '[iPAX-Admin] /var/icall/ipax-admin-system/storage/logs/ 配下に保存されているファイルのうち、7日より前のものを削除するタスク';

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        try {
            // 保持日数
            $keep_days = config('const.DELETE_LOG_FILES_DAYS');
            // 基底ディレクトリ
            $base_dir = config('const.LOG_FILE_DIR');

            // ディレクトリ存在確認
            if (!is_dir($base_dir)) {
                return;
            }

            // 削除対象閾値
            $threshold = strtotime('-' . $keep_days . ' days');

            // 再帰的にファイルを取得
            // RecursiveDirectoryIterator: ディレクトリを再帰的に走査するためのイテレータ
            // SKIP_DOTS: "." と ".." を除外するフラグ
            // RecursiveIteratorIterator: 再帰的なイテレータを平坦化して順番にアクセスできるようにするラッパー
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($base_dir, \FilesystemIterator::SKIP_DOTS)
            );

            foreach ($iterator as $fileInfo) {
                if (!$fileInfo->isFile()) {
                    continue;
                }
                // .gitignore は削除対象から除外
                if ($fileInfo->getFilename() === '.gitignore') {
                    continue;
                }
                // タイムスタンプ判定
                if ($fileInfo->getMTime() < $threshold) {
                    if (!unlink($fileInfo->getRealPath())) {
                        \Log::error('DeleteLogFiles: ファイル削除失敗: ' . $fileInfo->getRealPath());
                    }
                }
            }
        } catch (\Exception $e) {
            // ログファイルにエラーを書き込む
            \Log::error('DeleteLogFiles: ' . $e->getMessage());
        }
    }
}
