<?php

namespace App\Repositories\iPAX_DBReference;

use App\Models\iPAX_DBReference\D_UploadCsvFile;
use Carbon\Carbon;

class D_UploadCsvFileRepository implements D_UploadCsvFileRepositoryInterface
{
    /**
     * 指定されたアップロードCSVデータを条件で取得する
     * @param  array    $client_code        顧客コード
     * @param  int      $limit_cnt          取得するレコード数
     * @param  array    $where_param        検索条件
     * @param  int      $cleaning_server_id クリーニングサーバーID
     * @param  int|null $page_number        ページ番号（DataTable用、nullの場合は通常のpaginate）
     * @return object                       D_UploadCsvFileのCollection
     */
    public function getLatestUploadCsvCleaningSearchForm($client_code, $limit_cnt, $where_param, $cleaning_server_id, $page_number = null) {
        $uploadcsvfile = new D_UploadCsvFile($cleaning_server_id);

        $query = $uploadcsvfile->select(
            'D_UploadCsvFile.log_id as log_id'
            , 'D_UploadCsvFile.client_id as client_id'
            , 'D_UploadCsvFile.csvfile_name as csvfile_name'
            , 'D_UploadCsvFile.data_count as data_count'
            , 'D_UploadCsvFile.complate_count as complate_count'
            , 'D_UploadCsvFile.dl_key as dl_key'
            , 'D_UploadCsvFile.status as status'
            , 'D_UploadCsvFile.cancel as cancel'
            , 'D_UploadCsvFile.pause as pause'
            , 'D_UploadCsvFile.csvfile_savename as csvfile_savename'
            , 'D_UploadCsvFile.resultnotice_address as resultnotice_address'
            , 'D_UploadCsvFile.created_at as created_at'
            , 'D_UploadCsvFile.complate_date as complate_date'
            , 'D_UploadCsvFile.dlkey_input_type as dlkey_input_type'
            , 'D_UploadCsvFile.first_dl_date as first_dl_date'
        );

        // 顧客コードで絞り込み
        $query->where('D_UploadCsvFile.client_code', '=', $client_code);

        // 検索条件：登録日時(D_UploadCsvFile)
        if (!empty($where_param['regist_date']['from'])) {
            $query->where('D_UploadCsvFile.created_at', '>=', $where_param['regist_date']['from']);
        }
        if (!empty($where_param['regist_date']['to'])) {
            $query->where('D_UploadCsvFile.created_at', '<=', $where_param['regist_date']['to']);
        }

        // ソート処理（DataTable対応）
        if (!empty($where_param['sort_column']) && !empty($where_param['sort_order'])) {
            $sortableColumns = [
                'log_id' => 'D_UploadCsvFile.log_id',
                'created_at' => 'D_UploadCsvFile.created_at',
                'csvfile_name' => 'D_UploadCsvFile.csvfile_name',
                'complete_count' => 'D_UploadCsvFile.complate_count',
                'status' => 'D_UploadCsvFile.status',
                'complate_date' => 'D_UploadCsvFile.complate_date',
                'resultnotice_address' => 'D_UploadCsvFile.resultnotice_address',
                'dl_status' => 'D_UploadCsvFile.first_dl_date'
            ];

            $sort_column = $where_param['sort_column'];
            $sort_order = $where_param['sort_order'];

            if (array_key_exists($sort_column, $sortableColumns)) {
                $query->orderBy($sortableColumns[$sort_column], $sort_order);
            } else {
                // デフォルトソート
                $query->orderBy('D_UploadCsvFile.log_id', 'desc');
            }
        } else {
            // デフォルトソート（登録日時の新しい順）
            $query->orderBy('D_UploadCsvFile.log_id', 'desc');
        }

        // DataTable用のページネーション
        if ($page_number !== null) {
            return $query->paginate($limit_cnt, ['*'], 'page', $page_number);
        }

        return $query->paginate($limit_cnt);
    }

    /**
     * 指定されたアップロードCSVデータをログIDから取得する
     * @param  array    $log_id             ログID
     * @param  int      $cleaning_server_id クリーニングサーバーID
     * @return object                       D_UploadCsvFileのCollection
     */
    public function getTargetUploadCsvCleaning($log_id, $cleaning_server_id) {
        $uploadcsvfile = new D_UploadCsvFile($cleaning_server_id);
        $query = $uploadcsvfile->select(
            'D_UploadCsvFile.log_id as log_id'
            , 'D_UploadCsvFile.client_id as client_id'
            , 'D_UploadCsvFile.csvfile_name as csvfile_name'
            , 'D_UploadCsvFile.data_count as data_count'
            , 'D_UploadCsvFile.complate_count as complate_count'
            , 'D_UploadCsvFile.dl_key as dl_key'
            , 'D_UploadCsvFile.status as status'
            , 'D_UploadCsvFile.cancel as cancel'
            , 'D_UploadCsvFile.csvfile_savename as csvfile_savename'
            , 'D_UploadCsvFile.resultnotice_address as resultnotice_address'
            , 'D_UploadCsvFile.created_at as created_at'
            , 'D_UploadCsvFile.complate_date as complate_date'
            , 'D_UploadCsvFile.dlkey_input_type as dlkey_input_type'
            , 'D_UploadCsvFile.first_dl_date as first_dl_date'
        );

        /*
        $query->rightJoin('L_CheckmailSend', function ($join) {
            $join->on('L_ReplaceDomain.send_log_id', '=', 'L_CheckmailSend.log_id');
            $join->where('L_CheckmailSend.mail_id', '<>', 0);
        });
        */

        // ログIDで絞り込み
        if ($log_id > 0) {
            $query->where('D_UploadCsvFile.log_id', '=', $log_id);
        }

        return $query->first();
    }

    /**
     * アップロードCSVデータを登録する
     * @param   array   $data               各種設定のデータ
     * @param   int     $cleaning_server_id クリーニングサーバーID
     * @return
     */
    public function insertUploadCsvCleaning($data, $cleaning_server_id) {
        $uploadcsvfile = new D_UploadCsvFile($cleaning_server_id);
        $uploadcsvfile->create([
            'client_id' => $data['client_id'],
            'client_code' => $data['client_code'],
            'csvfile_name' => $data['csvfile_name'],
            'data_count' => 0,
            'complate_count' => 0,
            'dl_key' => '',
            'status' => 0,
            'csvfile_savename' => $data['csvfile_savename'],
            'fromaddress' => $data['fromaddress'],
            'mailaddress_column' => $data['mailaddress_column'],
            'resultnotice_address' => $data['resultnotice_address'],
            'outputdata_item_type' => $data['outputdata_item_type'],
            'csvdata_duplication_allowtype' => $data['csvdata_duplication_allowtype'],
            'use_awscleaning' => $data['use_awscleaning'],
            'sendmail_domain_list' => $data['sendmail_domain_list'],
            'use_dbcleaning' => $data['use_dbcleaning'],
            'dlkey_input_type' => $data['dlkey_input_type'],
            'is_claim_excluded' => $data['is_claim_excluded'],
        ]);
    }

    /**
     * アップロードCSVデータを更新する
     * @param  array $log_id                ログID
     * @param  array $data                  各種設定のデータ
     * @param  int   $cleaning_server_id    クリーニングサーバーID
     * @return
     */
    public function updateUploadCsvCleaning($log_id, $data, $cleaning_server_id) {
        $uploadcsvfile = new D_UploadCsvFile($cleaning_server_id);
        return $uploadcsvfile->where('log_id', $log_id)->update($data);
    }

    /**
     * 指定期間が過ぎたアップロードCSVデータを取得する
     *
     * @param   int     $cleaning_server_id クリーニングサーバーID
     * @return  Collection               保存期間が過ぎたデータ
     */
    public function getCreationWithSpecifiedTimePastData($cleaning_server_id)
    {
        $now_date = Carbon::now();   // 現在時刻
        $result_collection = collect();

        $upload_csvfile = new D_UploadCsvFile($cleaning_server_id);
        $upload_csvfile = $upload_csvfile->with('clientCode')->get();

        // アップロードデータが無い場合は終了
        if ($upload_csvfile->isEmpty()) {
            return $result_collection;
        }

        foreach ($upload_csvfile as $value) {
            // 各レコードの保存期間を計算
            if (isset($value->clientCode) && isset($value->clientCode->csv_upload_delete_term_day)) {
                $save_limit = $now_date->copy()->subDays($value->clientCode->csv_upload_delete_term_day);
            } else {
                // リレーション先が取得できない場合は、設定値を使用
                $save_limit = $now_date->copy()->subDays(config('const.csv_cleaning.DELETE_CSV_UPLOAD_FILES_TERM_DAY'));
            }

            if (!isset($value->updated_at)) {
                continue;
            }

            // 保存期間が過ぎた場合
            if ($value->updated_at < $save_limit) {
                $result_collection->push($value);
            }
        }

        return $result_collection;
    }

    /**
     * ログIDを指定して、データベースに保存されているCSVデータを削除する
     *
     * @param  array $log_id_array          削除するログID（複数指定可能、配列の形で指定）
     * @param  int   $cleaning_server_id    クリーニングサーバーID
     * @return  void
     */
    public function deleteData($log_id_array, $cleaning_server_id)
    {
        $uploadcsvfile = new D_UploadCsvFile($cleaning_server_id);
        $query = $uploadcsvfile->whereIn('log_id', $log_id_array);
        $query->delete();
    }

    /**
     * ログIDを指定して、DL完了フラグと初回DL日時を更新する
     *
     * @param  int  $log_id                 : ログID
     * @param  int  $cleaning_server_id     : クリーニングサーバーID
     * @return void
     */
    public function updateDlComplete($log_id, $cleaning_server_id)
    {
        $uploadcsvfile = new D_UploadCsvFile($cleaning_server_id);
        $query = $uploadcsvfile->where('log_id', $log_id);
        $query->update([
            'first_dl_date' => date('Y-m-d H:i:s')
        ]);
    }
}
