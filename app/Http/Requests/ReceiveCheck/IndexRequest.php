<?php

namespace App\Http\Requests\ReceiveCheck;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexRequest extends FormRequest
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
            'carrier' => ['nullable', 'integer', Rule::in(array_keys(config("const.CARRIER_LIST")))],
            'msg_date.from' => ['nullable', 'date'],
            'msg_date.to' => ['nullable', 'date'],
            'msg_send_date.from' => ['nullable', 'date'],
            'msg_send_date.to' => ['nullable', 'date'],
            'from_domain' => ['nullable', 'string'],
            'send_type' => ['nullable', 'string', Rule::in(array_keys(config("const.SEND_TYPE_LIST.name")))],
            'mail_status' => ['nullable', 'string', Rule::in(array_keys(config("const.MAIL_STATUS_LIST")))],
            'spam' => ['nullable', 'integer', Rule::in(array_keys(config("const.SPAM_LIST")))],
            'from_domain_group' => ['nullable', 'array'],
        ];
    }

    /**
     * エラーメッセージ
     * @return array エラーメッセージ
     */
    public function messages()
    {

        $messages = [
            "carrier.*" => "キャリア：不正な入力です。",
            "msg_date.*" => "受信日時：不正な入力です。",
            "msg_send_date.*" => "送信日時：不正な入力です。",
            "from_domain.*" => "FROMドメイン：不正な入力です。",
            "send_type.*" => "送信種別：不正な入力です。",
            "mail_status.*" => "着弾状態：不正な入力です。",
            "spam.*" => "SPAM判定：不正な入力です。",
            "from_domain_group.*" => "FROMドメイングループ：不正な入力です。",
        ];

        return $messages;
    }

}
