<?php

namespace App\Repositories\filter;

interface UsersRepositoryInterface
{
    /**
     * 指定されたオプトデータを検索フォームの条件で取得する
     * @param  int      $limit_cnt          取得するレコード数（0を指定すると全て取得）
     * @param  array    $where_param        検索条件（顧客コードは必須）
     * @param  int      $page_number        ページ番号（カスタムする場合は指定）
     * @return object                       usersコレクションの検索結果
     */
    public function getOptDataBySearchForm($limit_cnt, $where_param, $page_number = null);

    /**
     * ユーザーIDからオプトデータを取得する処理
     *
     * @param   string $user_id         オプトユーザーID
     * @param   string $client_code     顧客コード
     * @return  object
     */
    public function getOptDataByUserId($user_id, $client_code);

    /**
     * オプトステータスを更新する処理
     *
     * @param   array     $update_data      更新するデータ
     * @param   string    $user_id          オプトユーザーID
     * @param   string    $client_code      顧客コード
     * @return  void
     */
    public function updateOptStatus($update_data, $user_id, $client_code);

    /**
     * オプトデータを削除する処理
     *
     * @param   string  $user_id        削除対象のオプトユーザーID
     * @param   string  $client_code    顧客コード
     * @return  void
     */
    public function deleteOptData($user_id, $client_code);
}
