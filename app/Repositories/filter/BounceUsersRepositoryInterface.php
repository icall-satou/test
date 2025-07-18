<?php

namespace App\Repositories\filter;

interface BounceUsersRepositoryInterface
{
    /**
     * 指定されたバウンスデータを検索フォームの条件で取得する（bounce_users）
     * @param  int      $limit_cnt          取得するレコード数（0を指定すると全て取得）
     * @param  string   $client_code        顧客コード
     * @param  array    $where_param        検索条件
     * @param  int      $page_number        ページ番号（カスタムする場合は指定）
     * @return object                       bounce_usersコレクションの検索結果
     */
    public function getOptBounceDataBySearchForm($limit_cnt, $client_code, $where_param, $page_number = null);

    /**
     * 「bounce_users」「bounce_users_detail」「awsサプレッションリスト」から指定のメールアドレスのデータを削除する
     * @param  string   $client_code        顧客コード
     * @param  string   $mail_address       メールアドレス
     * @param  string   $instance_name      インスタンス名
     * @return void
     */
    public function deleteRelationBounceData($client_code, $mail_address, $instance_name = null);

    /**
     * 指定のバウンスデータを、一括削除用のデータとして保存する
     * @param  string   $client_code        顧客コード
     * @param  string   $mail_address       メールアドレス
     * @return void
     */
    public function saveBulkDeleteData($client_code, array $mail_address_list): void;

    /**
     * 一括削除用のデータ件数を取得する（bounce_bulk_deletion）
     * コレクションが空の場合は0を返す
     * @param  string   $client_code        顧客コード
     * @return int                          一括削除用のデータの件数
     */
    public function getBulkDeleteDataCount($client_code): int;
}
