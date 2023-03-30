<?php

namespace App\Repositories\iPAX_DBReference;

interface D_UploadCsvFileRepositoryInterface
{
    /**
     * 指定されたアップロードCSVデータを条件で取得する
     * @param  array    $client_code        顧客コード
     * @param  int      $limit_cnt          取得するレコード数
     * @param  array    $where_param        検索条件
     * @return object                       D_UploadCsvFileのCollection
     */
    public function getLatestUploadCsvCleaningSearchForm($client_code, $limit_cnt, $where_param);

    /**
     * 指定されたアップロードCSVデータをログIDから取得する
     * @param  array    $log_id             ログID
     * @return object                       D_UploadCsvFileのCollection
     */
    public function getTargetUploadCsvCleaning($log_id);

    /**
     * アップロードCSVデータを登録する
     * @param array $data   各種設定のデータ
     * @return 
     */
    public function insertUploadCsvCleaning($data);

    /**
     * アップロードCSVデータを更新する
     * @param  array $log_id ログID
     * @param  array $data   各種設定のデータ
     * @return 
     */
    public function updateUploadCsvCleaning($log_id, $data);

    /**
     * 作成日から$term_date日が過ぎている保存用のCSVファイルデータを取得する処理
     *
     * @param   string $term_date   保存期限（日）
     * @return  array
     */
    public function getCreationWithSpecifiedTimePastData($term_date);

    /**
     * ログIDを指定して、データベースに保存されているCSVデータを削除する
     *
     * @param   array $log_id_array 削除するログID（複数指定可能、配列の形で指定）
     * @return  void
     */
    public function deleteData($log_id_array);
}
