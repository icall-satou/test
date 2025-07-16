<?php

namespace App\Http\Requests\AccountManage;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class AccountUpdateRequest extends FormRequest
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
            'modal_id' => ['required', 'integer', 'exists:ipax_client_manage.D_ClientAccount,id'],
            'modal_name' => ['required', 'string', 'max:50'],
            'modal_email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('ipax_client_manage.D_ClientAccount', 'email') // メールアドレスの重複チェック
                    ->ignore($this->modal_id, 'id') // 現在の更新対象レコードを除外
                    ->where(function ($query) {
                        // 入力されたメールアドレスが現在のものと異なる場合のみチェック
                        return $query->where('email', '!=', $this->input('modal_email'));
                    }),
            ],
            'modal_additional_mail_addresses' => ['nullable', 'array', 'max:' . config('const.account_manage.ADD_MAIL_ADDRESS_MAX_COUNT')], // 最大件数制限
            'modal_additional_mail_addresses.*' => ['nullable', 'string', 'email', 'max:255', 'distinct'], // 各メールアドレスのバリデーション（重複チェック含む）
            'modal_password' => ['required', 'max:255', 'confirmed', 'min:8', 'regex:/^[\x21-\x7E]+$/'],
            'modal_client_id' => ['required', 'integer', 'exists:ipax_client_manage.M_Client,client_id'],
            'modal_role' => ['required', 'integer', Rule::in(array_values(config("const.ROLE_LIST")))],
            'modal_memo' => ['nullable', 'string', 'max:150'],
        ];
    }

    /**
     * エラーメッセージ
     * @return array エラーメッセージ
     */
    public function messages()
    {
        return [
            'modal_name.required' => 'ログイン名は必須です。',
            'modal_name.max' => 'ログイン名は50文字以内で入力してください。',
            'modal_name.*' => 'ログイン名にエラーがあります。',
            'modal_email.required' => 'メールアドレスは必須です。',
            'modal_email.email' => 'メールアドレスの形式が不正です。',
            'modal_email.max' => 'メールアドレスは255文字以内で入力してください。',
            'modal_email.unique' => 'メールアドレスは既に使用されています。',
            'modal_email.*' => 'メールアドレスにエラーがあります。',
            'modal_additional_mail_addresses.max' => '追加通知先アドレスは' . config('const.account_manage.ADD_MAIL_ADDRESS_MAX_COUNT') . '件まで登録できます。',
            'modal_additional_mail_addresses.*.email' => '追加通知先アドレスの形式が不正です。',
            'modal_additional_mail_addresses.*.max' => '追加通知先アドレスは255文字以内で入力してください。',
            'modal_additional_mail_addresses.*.distinct' => '追加通知先アドレスに重複があります。',
            'modal_password.required' => 'パスワードは必須です。',
            'modal_password.max' => 'パスワードは255文字以内で入力してください。',
            'modal_password.confirmed' => 'パスワードとパスワード確認が一致しません。',
            'modal_password.min' => 'パスワードは8文字以上で入力してください。',
            'modal_password.regex' => 'パスワードに使用できる文字は半角英数字と記号です。',
            'modal_password.*' => 'パスワードにエラーがあります。',
            'modal_client_id.*' => '顧客の選択にエラーがあります。',
            'modal_role.required' => '権限は必須です。',
            'modal_role.*' => '権限にエラーがあります。',
            'modal_memo.max' => 'メモは150文字以内で入力してください。',
            'modal_memo.*' => 'メモにエラーがあります。',
        ];
    }
}
