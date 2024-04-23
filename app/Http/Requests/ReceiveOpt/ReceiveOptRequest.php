<?php

namespace App\Http\Requests\ReceiveOpt;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReceiveOptRequest extends FormRequest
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
            'replace_domain' => ['nullable', 'string'],
            'opt_status' => ['nullable', 'string', Rule::in(array_keys(config("const.receive_opt.OPT_STATUS_LIST")))],
            'opt_status_change_date.from' => ['nullable', 'date'],
            'opt_status_change_date.to' => ['nullable', 'date'],
            'opt_in_date.from' => ['nullable', 'date'],
            'opt_in_date.to' => ['nullable', 'date'],
            'opt_out_date.from' => ['nullable', 'date'],
            'opt_out_date.to' => ['nullable', 'date'],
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
            "replace_domain.*" => "FROMドメイン：不正な入力です。",
            "opt_status.*" => "オプトステータス：不正な入力です。",
            "opt_status_change_date.*" => "オプト変更日時：不正な入力です。",
            "opt_in_date.*" => "オプトイン日時：不正な入力です。",
            "opt_out_date.*" => "オプトアウト日時：不正な入力です。",
        ];

        return $messages;
    }
}
