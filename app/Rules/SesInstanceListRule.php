<?php
// ------------------------------------------------------
// 「OPT+設定」で指定回線の選択肢として不正なものを選択していないかチェックする
// ------------------------------------------------------

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class SesInstanceListRule implements Rule
{
    private $domainListObject;  // 「opt_setting_ses_domain_list」コレクションから取得したデータ

    public function __construct($domain_list_object)
    {
        $this->domainListObject = $domain_list_object;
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
        if ($this->domainListObject->count() === 0) {
            return false;
        }

        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return '指定回線：不正な入力です。';
    }
}
