<?php

namespace App\Http\Requests\CommonSetting;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CommonSettingRequest extends FormRequest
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
            'client_code_name.*' => ['required', 'string', 'max:50'],
            'keep_screen_client_code' => ['nullable', 'boolean'],
        ];
    }

    /**
     *  バリデーション項目名定義
     * @return array
     */
    public function attributes()
    {
        return [
            'client_code_name.*' => '名前',
            'keep_screen_client_code' => '画面遷移時の管理コード維持フラグ',
        ];
    }

    /**
     * エラーメッセージ
     * @return array エラーメッセージ
     */
    public function messages()
    {
        $messages = [
            "client_code_name.*.required" => "名前：未入力です。",
            'client_code_name.*.max' => "名前：全角50文字以下に設定してください。",
            'keep_screen_client_code.*' => '画面遷移時の管理コード維持フラグ：不正な値です。',
        ];

        return $messages;
    }
}
