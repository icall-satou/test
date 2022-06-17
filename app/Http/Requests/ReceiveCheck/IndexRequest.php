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
        ];

        return $messages;
    }

}
