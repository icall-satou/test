<?php

namespace App\Repositories\filter;

interface OptSettingSesDomainRepositoryInterface
{

    /**
     * ドメインリストを取得する処理
     *
     * @param   string  $client_code    ：顧客コード
     * @return  object                  ：取得したドメインリスト
     */
    public function getDomain($client_code);

    /**
     * 指定インスタンスのドメイン情報を更新する処理
     *
     * @param string    $client_code        :顧客コード
     * @param string    $instance           :インスタンス名（postfix-1など）
     * @param array     $update_domain      :更新対象のドメイン情報
     * @return void
     */
    public function updateDomain($client_code, $instance, $update_domain);

}
