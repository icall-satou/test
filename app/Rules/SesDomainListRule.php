<?php
// ------------------------------------------------------
// 「OPT+設定」でFromドメインに設定する選択肢が不正なものでは無いか確認する処理
// ------------------------------------------------------

namespace App\Rules;


use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class SesDomainListRule implements Rule
{
    private $domainListObject;  // 「opt_setting_ses_domain_list」コレクションから取得したデータ
    private $carrier;           // キャリア

    public function __construct($domain_list_object, $carrier)
    {
        $this->domainListObject = $domain_list_object;
        $this->carrier = $carrier;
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
        // 設定可能なドメインリストを取得
        $domain_list = $this->domainListObject->pluck('domain')->toArray();

        // Fromドメインとして設定した値から、設定可能なドメインを除外した値を取得
        $diff = array_diff($value, $domain_list);

        // 設定可能なドメイン以外を不正に選択している場合
        if (!empty($diff)) {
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
        return 'Fromドメイン設定：「' . $this->carrier . '」のFromドメイン設定が不正です。';
    }
}
