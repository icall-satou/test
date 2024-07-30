<?php
// ------------------------------------------------------
// メールアドレスの配列から、無効なメールアドレスを検証するルール
// new MultipleEmailAddressRule（メッセージ先頭に追加したい言葉、項目名などを設定できます）
// ------------------------------------------------------

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class MultipleEmailAddressRule implements Rule
{
    private $itemName;  // エラーメッセージ先頭に置く項目名
    private $fail_address;  // 無効なメールアドレスを保存


    public function __construct($item_name = "")
    {
        $this->itemName = $item_name;
        $this->fail_address = [];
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
            // メールアドレス形式ではない入力が1つでもあった場合エラーにする
            if (!preg_match(config('const.REGEXP_MAIL_ADDRESS'), $mail_address)) {
                $this->fail_address[] = $mail_address; // 無効なメールアドレスを保存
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
        $invalid_addresses = implode(', ', array_unique($this->fail_address));
        return $this->itemName . '：「' . $invalid_addresses . '」メールアドレス形式が不正です。';
    }
}
