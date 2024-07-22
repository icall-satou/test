<?php

namespace App\Repositories\iPAX_DBReference;

interface D_UploadCsvFileRepositoryInterface
{
    /**
     * 指定されたアップロードCSVデータを条件で取得する
     * @param  array    $client_code        顧客コード
     * @param  int      $limit_cnt          取得するレコード数
     * @param  array    $where_param        検索条件
     * @param  int      $cleaning_server_id クリーニングサーバーID
     * @return object                       D_UploadCsvFileのCollection
     */
    public function getLatestUploadCsvCleaningSearchForm($client_code, $limit_cnt, $where_param, $cleaning_server_id);

    /**
     * 指定されたアップロードCSVデータをログIDから取得する
     * @param  array    $log_id             ログID
     * @param  int      $cleaning_server_id クリーニングサーバーID
     * @return object                       D_UploadCsvFileのCollection
     */
    public function getTargetUploadCsvCleaning($log_id, $cleaning_server_id);

    /**
     * アップロードCSVデータを登録する
     * @param   array   $data               各種設定のデータ
     * @param   int     $cleaning_server_id クリーニングサーバーID
     * @return 
     */
    public function insertUploadCsvCleaning($data, $cleaning_server_id);

    /**
     * アップロードCSVデータを更新する
     * @param  array $log_id                ログID
     * @param  array $data                  各種設定のデータ
     * @param  int   $cleaning_server_id    クリーニングサーバーID
     * @return 
     */
    public function updateUploadCsvCleaning($log_id, $data, $cleaning_server_id);

    /**
     * 作成日から$term_date日が過ぎている保存用のCSVファイルデータを取得する処理
     *
     * @param   string  $term_date          保存期限（日）
     * @param   int     $cleaning_server_id クリーニングサーバーID
     * @return  array               保存期間が過ぎたデータ
     */
    public function getCreationWithSpecifiedTimePastData($term_date, $cleaning_server_id);

    /**
     * ログIDを指定して、データベースに保存されているCSVデータを削除する
     *
     * @param  array $log_id_array          削除するログID（複数指定可能、配列の形で指定）
     * @param  int   $cleaning_server_id    クリーニングサーバーID
     * @return  void
     */
    public function deleteData($log_id_array, $cleaning_server_id);

    /**
     * ログIDを指定して、DL完了フラグと初回DL日時を更新する
     *
     * @param  int  $log_id                 : ログID
     * @param  int  $cleaning_server_id     : クリーニングサーバーID
     * @return void
     */
    public function updateDlComplete($log_id, $cleaning_server_id);
}
