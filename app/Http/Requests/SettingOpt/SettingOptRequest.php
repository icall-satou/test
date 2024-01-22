<?php

namespace App\Http\Requests\SettingOpt;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SettingOptRequest extends FormRequest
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
            'opt_out_method' => ['integer', Rule::in(array_keys(config("const.setting_opt.OPT_OUT_METHOD")))]
        ];
    }

    /**
     *  バリデーション項目名定義
     * @return array
     */
    public function attributes()
    {
        return [
            'opt_out_method' => 'オプトアウト形式'
        ];
    }

    /**
     * エラーメッセージ
     * @return array エラーメッセージ
     */
    public function messages()
    {
        $messages = [
            "opt_out_method.*" => "オプトアウト形式：不正な入力です。",
        ];

        return $messages;
    }
}
