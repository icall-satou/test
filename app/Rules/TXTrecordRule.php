<?php
// ------------------------------------------------------
// メールアドレスの配列から、各ドメインのTXTレコードを検証するルール
// ------------------------------------------------------

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class TXTrecordRule implements Rule
{
    private $fail_addresses;  // MXレコードが見つからなかったメールアドレスを保存
    private $client_code; // 管理コード

    public function __construct($client_code)
    {
        $this->fail_addresses = [];
        $this->client_code = $client_code;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string   $attribute
     * @param  mixed    $value
     * @return bool     $validation_return_value    true    : バリデーション通る
     *                                              false   : バリデーションエラー
     */
    public function passes($attribute, $value)
    {
        // TXTレコードチェックを行わない管理コードの場合
        if (in_array($this->client_code, config('const.csv_cleaning.TXT_CHECK_EXCLUDE_LIST'))) {
            return true;
        }

        // 比較用SPFレコードのドメイン配列取得
        $spf_include_array = config('const.csv_cleaning.SPF_INCLUDE');
        $spf_include_array = array_combine($spf_include_array, $spf_include_array);

        foreach ($value as $mail_address) {
            // メールアドレスからドメイン部分を抽出
            $domain = substr(strrchr($mail_address, "@"), 1);

            // ドメインが空または無効な場合はスキップ
            if (empty($domain) || !filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
                $this->fail_addresses[] = $mail_address;
                continue;
            }

            // DNS TXTレコードを取得
            $txt_records = dns_get_record($domain, DNS_TXT);

            // TXTレコードが見つからなかった場合
            if (empty($txt_records)) {
                $this->fail_addresses[] = $mail_address;
                continue;
            }

            $check = false; // include:のドメインの存在チェックフラグ
            foreach ($txt_records as $record) {
                if (isset($record['txt'])) {
                    $txt = is_array($record['txt']) ? implode(' ', $record['txt']) : $record['txt'];
                    // TXTレコードのincludeからドメインを抽出
                    $text_domain_array = $this->getDomainFromSpfInclude($txt);
                    if (empty($text_domain_array)) {
                        continue;
                    }

                    // include:のドメインの存在チェック
                    foreach ($text_domain_array as $text_domain) {
                        if (isset($spf_include_array[$text_domain])) {
                            $check = true;
                            break 2; // 外側のループも抜ける
                        }
                    }
                }
            }
            if (!$check) {
                // 1つもinclude:のドメインが含まれていない場合
                $this->fail_addresses[] = $mail_address;
            }
        }

        return empty($this->fail_addresses);
    }

    public function message()
    {
        $invalid_addresses = implode(', ', array_unique($this->fail_addresses));
        return 'Fromアドレス（TXT）：「' . $invalid_addresses . '」のドメインのTXTレコードが対象のSPFレコードに含まれていません。';
    }

    /**
     * SPFレコードからinclude:のドメインを抽出
     *
     * @param string $spfRecord
     * @return array
     */
    private function getDomainFromSpfInclude($spfRecord)
    {
        preg_match_all('/include:([a-zA-Z0-9.-]+)/', $spfRecord, $matches);
        return $matches[1];
    }
}
