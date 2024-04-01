<?php

namespace App\Repositories\filter;

interface OptSettingSesDomainListRepositoryInterface
{

    /**
     * インスタンスを指定して、ドメインリストを取得する処理
     *
     * @param   string  $client_code    ：顧客コード
     * @return  object                  ：取得したドメインリスト
     */
    public function getDomainList($client_id);

}
