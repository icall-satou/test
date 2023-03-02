<?php

namespace App\Repositories\filter;

interface UsersRepositoryInterface
{
    /**
     * 指定されたオプトデータを検索フォームの条件で取得する
     * @param  int      $limit_cnt          取得するレコード数（0を指定すると全て取得）
     * @param  array    $where_param        検索条件（顧客コードは必須）
     * @return object                       usersコレクションの検索結果
     */
    public function getOptDataBySearchForm($limit_cnt, $where_param);
}
