<?php

namespace App\Http\Requests\ReceiveTotalOpt;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TotalOptRequest extends FormRequest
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
            'search_type' => ['nullable', 'string', Rule::in(array_keys(config("const.receive_total_opt.SEARCH_TYPE_RADIO_LIST")))],
            'search_date' => ['nullable', 'date'],
            'send_type' => ['nullable', 'integer', Rule::in(array_keys(config("const.receive_total_opt.SEND_TYPE_SELECT_LIST")))],
        ];
    }

    /**
     * エラーメッセージ
     * @return array エラーメッセージ
     */
    public function messages()
    {

        $messages = [
            "search_type.*" => "検索タイプ：不正な入力です。",
            "search_date.*" => "検索日：不正な入力です。",
            "send_type.*" => "送信種別：不正な入力です。",
        ];

        return $messages;
    }

}
