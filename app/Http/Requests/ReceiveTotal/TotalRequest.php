<?php

namespace App\Http\Requests\ReceiveTotal;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TotalRequest extends FormRequest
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
            'from_domain_group' => ['nullable', 'integer'],
            'from_domain' => ['nullable', 'string'],
            'search_type' => ['nullable', 'string', Rule::in(array_keys(config("const.receive_total.SEARCH_TYPE_RADIO_LIST")))],
            'search_date' => ['nullable', 'date'],
        ];
    }

    /**
     * エラーメッセージ
     * @return array エラーメッセージ
     */
    public function messages()
    {

        $messages = [
            "from_domain_group.*" => "FROMドメイングループ：不正な入力です。",
            "from_domain.*" => "FROMドメイン：不正な入力です。",
            "search_type.*" => "検索タイプ：不正な入力です。",
            "search_date.*" => "検索日：不正な入力です。",
        ];

        return $messages;
    }

}
