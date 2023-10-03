<?php

namespace App\Console\Commands;

use App\Repositories\iPAX_DBReference\D_UploadCsvFileRepositoryInterface;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class DeleteCsvDownloadFiles extends Command
{
    // コマンドの名前
    protected $signature = 'command:DeleteCsvDownloadFiles';
    // コマンドの説明
    protected $description = '[Check+管理画面側] 保存期間が過ぎたCSVファイルを削除する処理';

    protected $D_UploadCsvFileRepository;
    private $csvDownloadFileDirectory = []; // 管理サーバーのCSVファイルを格納しているディレクトリ一覧

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(D_UploadCsvFileRepositoryInterface $D_UploadCsvFileRepository)
    {
        $this->D_UploadCsvFileRepository = $D_UploadCsvFileRepository;

        // 管理サーバーのCSVファイル格納ディレクトリを設定
        $this->csvDownloadFileDirectory = [
            config('const.csv_cleaning.CLEANING_CSV_DOWNLOAD_BASE_DIRECTRY')
            , config('const.csv_cleaning.CLEANING_CSV_DOWNLOAD_ORIGINAL_DIRECTRY')
            , config('const.csv_cleaning.CLEANING_CSV_DOWNLOAD_RCPTERROR_DIRECTRY')
            , config('const.csv_cleaning.CLEANING_CSV_DOWNLOAD_DATAERROR_DIRECTRY')
        ];

        // DBクリーニングサーバーの台数分削除処理を実行
        for ($cnt = 1; $cnt <= config('const.csv_cleaning.CLEANING_SERVER_SETTING_COUNT'); $cnt++) {
            // 保存期間が過ぎている削除対象のデータを取得（引数に保存日数を設定）
            $delete_target_data = [];
            // DBクリーニングサーバーIDとして「$cnt」を渡す
            $delete_target_data = $this->D_UploadCsvFileRepository->getCreationWithSpecifiedTimePastData(config('const.csv_cleaning.DELETE_CSV_DOWNLOAD_FILES_TERM_DAY'), $cnt);

            // CSVクリーニング画面からCSVをダウンロードする際のCSVファイルの保存ディレクトリに格納されているcsvファイルで、保存期間が過ぎているデータを削除
            foreach ($delete_target_data as $value) {
                $this->deleteCsvDownloadFiles($value["csvfile_savename"]);
            }
        }
        
    }

    /**
     * [Check+管理画面側] 引数に指定したCSVファイルを削除する処理
     *
     * @param   string  $file_name      削除予定のファイル名
     * @return  void
     */
    public function deleteCsvDownloadFiles($file_name)
    {
        // 各ディレクトリごとに指定のファイルを削除する
        foreach ($this->csvDownloadFileDirectory as $directory_name) {
            $file_path = "";                    // 削除対象のファイルパス
            $serve_file_name = $file_name;      // 各ディレクトリに保存されているファイル名

            if ($directory_name !== config('const.csv_cleaning.CLEANING_CSV_DOWNLOAD_BASE_DIRECTRY')) {
                // 格納されているディレクトリに応じてファイル名を変更
                $serve_file_name = $directory_name."_".$file_name;
            }
            $file_path = config('const.csv_cleaning.CLEANING_CSV_STORAGE_DIRECTRY')."/".$directory_name."/".$serve_file_name;

            if (Storage::disk('public')->exists($file_path)) {
                // ファイルが存在していれば削除
                Storage::disk('public')->delete($file_path);
            }
        }
    }
}
