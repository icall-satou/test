<?php
// ------------------------------------------------------
// 改行区切りで複数行のメールアドレスの確認を行う時に使用するルール
// new MultipleEmailAddressRule（メッセージ先頭に追加したい言葉、項目名などを設定できます）
// ------------------------------------------------------

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class MultipleEmailAddressRule implements Rule
{
    private $itemName;  // エラーメッセージ先頭に置く項目名

    public function __construct($item_name = "")
    {
        $this->itemName = $item_name;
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
        $mail_address_array = [];           // メールアドレス格納用配列
        $validation_return_value = true;    // バリデーションチェックフラグ(falseでエラー)

        // 改行区切りでメールアドレスを取得
        $value = str_replace(array("\r\n", "\r", "\n"), "\n", $value);
        $mail_address_array = explode("\n", $value);

        foreach ($mail_address_array as $mail_address) {
            // メールアドレス形式ではない入力が1つでもあった場合エラーにする
            if (!preg_match(config('const.REGEXP_MAIL_ADDRESS'), $mail_address)) {
                $validation_return_value = false;
                break;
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
        return $this->itemName.'メールアドレス形式の入力を行ってください。';
    }
}
