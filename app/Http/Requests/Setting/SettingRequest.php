<?php

namespace App\Http\Requests\Setting;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'email_notification' => ['integer', Rule::in(array_keys(config("const.setting.MAIL_NOTIFICATION")))],
            'rate.*' => ['nullable', 'numeric', 'between:0,99.9'],
            'mail_address.*' => ['string', 'email', 'distinct'],
        ];
    }

    /**
     *  バリデーション項目名定義
     * @return array
     */
    public function attributes()
    {
        return [
            'email_notification' => 'メール通知',
            'rate.*' => '送信成功率の閾値',
            'mail_address.*' => 'メールアドレス'
        ];
    }

    /**
     * エラーメッセージ
     * @return array エラーメッセージ
     */
    public function messages()
    {

        $messages = [
            "email_notification.*" => "メール通知：不正な入力です。",
            "rate.*" => "各キャリアの送信成功率の閾値：0～99.9までの数値を入力してください。",
            "mail_address.*" => "メールアドレス：不正な入力です。",
        ];

        return $messages;
    }
}
