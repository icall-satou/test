<?php

namespace App\Repositories\filter;

interface BounceUsersRepositoryInterface
{
    /**
     * 指定されたバウンスデータを検索フォームの条件で取得する
     * @param  int      $limit_cnt          取得するレコード数（0を指定すると全て取得）
     * @param  string   $client_code        顧客コード
     * @param  array    $where_param        検索条件
     * @return object                       bounce_usersコレクションの検索結果
     */
    public function getOptBounceDataBySearchForm($limit_cnt, $client_code, $where_param);
}
