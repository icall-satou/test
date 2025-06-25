<?php

namespace App\Http\Requests\AccountManage;

use Illuminate\Foundation\Http\FormRequest;

class AccountDeleteRequest extends FormRequest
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
            'account_id' => ['required', 'integer', 'exists:D_ClientAccount,id'],
        ];
    }

    /**
     * エラーメッセージ
     * @return array エラーメッセージ
     */
    public function messages()
    {
        $messages = [
            "account_id.*" => "アカウントID が正しくありません。",
        ];

        return $messages;
    }

    /**
     * 前処理
     * パラメータがバリデーションチェックを通らないため
     * @return void
     */
    public function prepareForValidation()
    {
        $this->merge([
            'account_id' => $this->route('account_id'),
        ]);
    }
}
