<?php

namespace App\Console\Commands;

use App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface;
use App\Repositories\iPAX_DBReference\D_UploadCsvFileRepositoryInterface;
use Illuminate\Console\Command;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class DeleteCsvUploadFiles extends Command
{
    // コマンドの名前
    protected $signature = 'command:DeleteCsvUploadFiles';
    // コマンドの説明
    protected $description = '[クリーニングサーバー側] 保存期間が過ぎたCSVファイルを削除する処理';

    protected $M_ClientRepository;
    protected $D_UploadCsvFileRepository;
    private $csvUploadFileDirectory = [];                       // CSVクリーニングサーバーのCSVファイルを格納しているディレクトリ一覧
    const BASE_DELETE_TABLE_NAME = "D_UploadCsvFileDetail_";    // 削除するテーブル名の共通部分

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(M_ClientRepositoryInterface $M_ClientRepository, D_UploadCsvFileRepositoryInterface $D_UploadCsvFileRepository)
    {
        $this->M_ClientRepository = $M_ClientRepository;
        $this->D_UploadCsvFileRepository = $D_UploadCsvFileRepository;

        //  CSVクリーニングサーバーのCSVファイル格納ディレクトリを設定
        $this->csvUploadFileDirectory = [
            config('const.csv_cleaning.CLEANING_CSV_UPLOAD_DIRECTRY')
            , config('const.csv_cleaning.CLEANING_CSV_TEMP_UPLOAD_DIRECTRY')
        ];

        // 保存期間が過ぎている削除対象のデータを取得（引数に保存日数を設定）
        $delete_target_data = [];
        $delete_target_data = $this->D_UploadCsvFileRepository->getCreationWithSpecifiedTimePastData(config('const.csv_cleaning.DELETE_CSV_UPLOAD_FILES_TERM_DAY'));

        $delete_target_log_id = []; // 削除するログID
        // /var/icall/csv/内のサブディレクトリ以下にあるcsvファイルで、保存期間が過ぎているデータを削除
        foreach ($delete_target_data as $value) {
            $this->deleteCsvUploadFiles($value["csvfile_savename"], $value["client_id"], $value["client_code"]);
            $this->deleteUploadCsvFileDetailTable($value["log_id"]);
            $delete_target_log_id[] = $value["log_id"];
        }
        if (!empty($delete_target_log_id)) {
            // CSVデータのベースデータ(D_UploadCsvFile)についてもDELETE
            $this->D_UploadCsvFileRepository->deleteData($delete_target_log_id);
        }
    }

    /**
     * [クリーニングサーバー側]保存期間が過ぎているCSVファイルを削除する処理
     *
     * @param   string  $file_name      削除予定のファイル名
     * @param   int     $client_id      顧客ID
     * @param   string  $client_code    顧客コード
     * @return  void
     */
    public function deleteCsvUploadFiles($file_name, $client_id, $client_code)
    {
        // CSVをアップロードする顧客の利用するクリーニングサーバーIDを取得しサーバー情報をセット
        $client_info = $this->M_ClientRepository->getClient($client_id);
        $cleaning_server_name = 'cleaning_sftp'.$client_info->cleaning_server_id;

        // 各ディレクトリごとに指定のファイルを削除する
        foreach ($this->csvUploadFileDirectory as $directory_name) {
            $file_path = "";    // 削除対象のファイルパス
            if ($directory_name === config('const.csv_cleaning.CLEANING_CSV_UPLOAD_DIRECTRY')) {
                $file_path = $directory_name."/".$client_code."/".$file_name;
            } else {
                $file_path = $directory_name."/".$file_name;
            }

            if (Storage::disk($cleaning_server_name)->exists($file_path)) {
                // ファイルが存在していれば削除
                Storage::disk($cleaning_server_name)->delete($file_path);
            }
        }
    }

    /**
     * D_UploadCsvFileDetail_XXテーブルを削除する処理（XXにはD_UploadCsvFileテーブルのlog_idが入る）
     *
     * @param   int     $log_id     D_UploadCsvFileテーブルのlog_id
     * @return  void
     */
    public function deleteUploadCsvFileDetailTable($log_id)
    {
        $delete_table_name = self::BASE_DELETE_TABLE_NAME.$log_id;
        $db = Schema::connection(config('database.dbReference'));
        $db->dropIfExists($delete_table_name);
    }
}
