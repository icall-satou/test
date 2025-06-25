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
            'email_notification_threshold' => ['integer', 'gte:0'],
            'rate.*' => ['nullable', 'numeric', 'between:0,99.9'],
            'mail_address.*' => ['email', 'distinct'],
            'without_spam_flag.*' => [Rule::in(array_keys(config("const.setting.SPAM_DECISION_TEXT")))]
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
            'email_notification_threshold' => '通知対象送信数',
            'rate.*' => '通知成功率の閾値',
            'mail_address.*' => '通知先メールアドレス',
            'without_spam_flag.*' => '迷惑メール設定'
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
            "email_notification_threshold.*" => "通知対象送信数：0以上の整数を入力してください。",
            "rate.*.numeric" => "各キャリアの送信成功率の閾値：数値を入力してください。",
            "rate.*.between" => "各キャリアの送信成功率の閾値：0～99.9までの数値を入力してください。",
            "mail_address.*.email" => "メールアドレス：不正な入力です。",
            "mail_address.*.distinct" => "メールアドレス：入力が重複しています",
            "without_spam_flag.*.*" => "迷惑メール設定：不正な入力です。",
        ];

        return $messages;
    }
}
