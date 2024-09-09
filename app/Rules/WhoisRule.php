<?php
// ------------------------------------------------------
// メールアドレスの配列から、各ドメインのwhoisステータスと有効期限を検証するルール
// ------------------------------------------------------

namespace App\Rules;

use App\Libs\CommonStringClass;
use Illuminate\Contracts\Validation\Rule;
use Carbon\Carbon;

class WhoisRule implements Rule
{
    private $fail_addresses;  // WHOISチェックで問題があったメールアドレスを保存
    private $expiring_addresses; // 有効期限が1週間以内のメールアドレスを保存
    private $client_code; // 管理コード
    private $whois_server; // WHOISサーバー
    private $whois_pattern; // 有効期限取得用の正規表現
    const WHOIS_EXPIRE_WEEK = 7; // 有効期限切れのメールアドレスを検知する日数

    public function __construct($client_code)
    {
        $this->fail_addresses = [];
        $this->expiring_addresses = [];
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
        $now = Carbon::now();

        foreach ($value as $mail_address) {
            // メールアドレスからドメイン部分を抽出
            $domain = substr(strrchr($mail_address, "@"), 1);

            // サブドメイン除外
            $domain = CommonStringClass::replaceSubdomainToRootDomain($domain);

            // ドメインが空または無効な場合はスキップ
            if (empty($domain) || !filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
                $this->fail_addresses[] = $mail_address;
                continue;
            }

            // WHOISサーバーと有効期限の正規表現を設定
            $this->whois_server = '';
            $this->whois_pattern = '';
            $this->setWhoisData($domain);

            // WHOISクエリを実行
            $whois_result = [];
            if (!empty($this->whois_server)) {
                // WHOISサーバーが設定されている場合
                exec('whois -h' . ' ' . $this->whois_server . ' ' . $domain, $whois_result);
                // confで指定したwhoisサーバーに接続できなかった場合、デフォルトのwhoisコマンドを実行
                if (empty($whois_result)) {
                    exec('whois ' . $domain, $whois_result);
                }
            } else {
                // confのどのトップドメインにも対応していない場合
                exec('whois ' . $domain, $whois_result);
            }

            // whoisコマンドが失敗した場合
            if (empty($whois_result)) {
                $this->fail_addresses[] = $mail_address;
                continue;
            }

            $whois_result = implode("\n", $whois_result);

            // 'serverhold' または 'ClientHold' が含まれているかチェック
            if (preg_match('/(serverhold|ClientHold)/i', $whois_result)) {
                $this->fail_addresses[] = $mail_address;
                continue;
            }

            // 有効期限チェックを行わない管理コードの場合
            if (in_array($this->client_code, config('const.csv_cleaning.WHOIS_EXPIRATION_CHECK_EXCLUDE_LIST'))) {
                continue;
            }

            // 初期化
            $expiration = null;

            // 有効期限をチェック
            if (empty($this->whois_pattern)) {
                // その他のトップドメインの場合
                foreach (config('const.csv_cleaning.OTHER_TOP_DOMAIN_INFO') as $str) {
                    if (preg_match($str, $whois_result, $matches)) {
                        $expiration = Carbon::parse($matches[1]);
                        break;
                    }
                }
            } else {
                if (preg_match($this->whois_pattern, $whois_result, $matches)) {
                    // トップドメインに応じた正規表現
                    $expiration = Carbon::parse($matches[1]);
                }
            }

            if (isset($expiration)) {
                $expiration = $expiration->setTimezone('Asia/Tokyo');

                if ($expiration->diffInDays($now) <= self::WHOIS_EXPIRE_WEEK) {
                    $this->expiring_addresses[] = $mail_address;
                }
            } else {
                // 有効期限の取得に失敗した場合
                $this->fail_addresses[] = $mail_address;
            }
        }

        // 両方が空の場合成功、それ以外はエラー
        return empty($this->fail_addresses) && empty($this->expiring_addresses);
    }

    public function message()
    {
        $messages = [];

        if (!empty($this->fail_addresses)) {
            $invalid_addresses = implode(', ', array_unique($this->fail_addresses));
            $messages[] = 'Fromアドレス（HOLD）：「' . $invalid_addresses . '」のドメインがHOLDされています。';
        }

        if (!empty($this->expiring_addresses)) {
            $expiring_addresses = implode(', ', array_unique($this->expiring_addresses));
            $messages[] = 'Fromアドレス（有効期限切れ）：「' . $expiring_addresses . '」のドメインの有効期限が1週間以内です。';
        }

        return $messages;
    }

    /**
     * WHOISサーバーと有効期限の正規表現を設定
     *
     * @param string $domain
     * @return void
     */
    private function setWhoisData($domain)
    {
        $domain_parts = explode('.', $domain);
        $top_domain_info = config('const.csv_cleaning.TOP_DOMAIN_INFO');
        $domain_part_count = count($domain_parts) - 1; // ドメイン部分の数 .co.jp なら 2

        // 複合的なTLDに対応するため、ドメイン部分を後ろから順に確認
        for ($i = $domain_part_count; $i >= 0; $i--) {
            $possible_tld = implode('.', array_slice($domain_parts, $i)); // $i以降全て配列として取得し、文字列として連結
            if (isset($top_domain_info[$possible_tld])) {
                $this->whois_server = $top_domain_info[$possible_tld]['server'];
                $this->whois_pattern = $top_domain_info[$possible_tld]['pattern'];
            }
        }
    }
}
