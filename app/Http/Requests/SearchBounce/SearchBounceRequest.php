<?php

namespace App\Http\Requests\SearchBounce;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SearchBounceRequest extends FormRequest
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
            'mail_address' => ['nullable', 'string'],
            'send_date.from' => ['nullable', 'date'],
            'send_date.to' => ['nullable', 'date'],
            'type' => ['nullable', 'string', Rule::in(array_keys(config("const.search_bounce.TYPE_LIST")))],
            'sub_type' => ['nullable', 'string', Rule::in(array_keys(config("const.search_bounce.SUB_TYPE_VALUE_LIST")))],
        ];
    }

    /**
     * エラーメッセージ
     * @return array エラーメッセージ
     */
    public function messages()
    {
        $messages = [
            "mail_address.*" => "メールアドレス：不正な入力です。",
            "send_date.*" => "バウンス判定日時：不正な入力です。",
            "type.*" => "バウンスタイプ：不正な入力です。",
            "sub_type.*" => "ステータス：不正な入力です。",
        ];

        return $messages;
    }
}
