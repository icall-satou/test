<?php
// ------------------------------------------------------
// メールアドレスの配列から、各ドメインのMXレコードを検証するルール
// ------------------------------------------------------

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class MXrecordRule implements Rule
{
    private $fail_addresses;  // MXレコードが見つからなかったメールアドレスを保存

    public function __construct()
    {
        $this->fail_addresses = [];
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
        $validation_return_value = true;    // バリデーションチェックフラグ(falseでエラー)

        foreach ($value as $mail_address) {
            // メールアドレスからドメイン部分を抽出
            $domain = substr(strrchr($mail_address, "@"), 1);

            // ドメインが空または無効な場合はスキップ
            if (empty($domain) || !filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
                $this->fail_addresses[] = $mail_address;
                continue;
            }

            // ドメインのMXレコードを確認
            if (!checkdnsrr($domain, 'MX')) {
                $this->fail_addresses[] = $mail_address; // MXレコードが見つからなかったメールアドレスを保存
                $validation_return_value = false;
            }
        }

        return $validation_return_value;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        $invalid_addresses = implode(', ', array_unique($this->fail_addresses));
        return 'Fromアドレス（MX）：「' . $invalid_addresses . '」のドメインのMXレコードがありません。';
    }
}
