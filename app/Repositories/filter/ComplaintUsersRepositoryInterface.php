<?php

namespace App\Repositories\filter;

interface ComplaintUsersRepositoryInterface
{
    /**
     * 指定された苦情データを検索フォームの条件で取得する（complaint_users）
     * @param  int      $limit_cnt          取得するレコード数（0を指定すると全て取得）
     * @param  string   $client_code        顧客コード
     * @param  array    $where_param        検索条件
     * @param  int      $page_number        ページ番号（カスタムする場合は指定）
     * @return object                       complaint_usersコレクションの検索結果
     */
    public function getComplaintDataBySearchForm($limit_cnt, $client_code, $where_param, $page_number = null);

    /**
     * 「complaint_users」から指定のメールアドレスのデータを削除する
     * @param  string   $client_code        顧客コード
     * @param  string   $mail_address       メールアドレス
     * @return void
     */
    public function deleteComplaintData($client_code, $mail_address);

    /**
     * 検索条件に一致する苦情データを一括削除する
     * @param  string   $client_code        顧客コード
     * @param  array    $where_param        検索条件
     * @return int                          削除されたレコード数
     */
    public function bulkDeleteComplaintData($client_code, array $where_param): int;
}
