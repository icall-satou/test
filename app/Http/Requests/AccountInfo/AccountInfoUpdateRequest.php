<?php

namespace App\Http\Requests\AccountInfo;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * アカウント情報更新用リクエスト
 */
class AccountInfoUpdateRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:50'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'max:255', 'confirmed', 'min:8', 'regex:/^[\\x21-\\x7E]+$/'],
            'additional_mail_addresses' => ['nullable', 'array', 'max:' . config('const.account_manage.ADD_MAIL_ADDRESS_MAX_COUNT')],
            'additional_mail_addresses.*' => ['nullable', 'string', 'email', 'max:255', 'distinct'],
            'account_id' => [
                'nullable',
                'integer',
                Rule::exists('ipax_client_manage.D_ClientAccount', 'id')->where(function ($query) {
                    // ログインユーザーと同じ client_id のみ対象
                    return $query->where('client_id', Auth::user()->client_id);
                }),
            ],
        ];
    }

    /**
     * エラーメッセージ
     *
     * @return array
     */
    public function messages()
    {
        return [
            'name.required' => 'ログイン名は必須です。',
            'name.max' => 'ログイン名は50文字以内で入力してください。',
            'name.*' => 'ログイン名にエラーがあります。',

            'email.required' => 'メールアドレスは必須です。',
            'email.email' => 'メールアドレスの形式が不正です。',
            'email.max' => 'メールアドレスは255文字以内で入力してください。',
            'email.*' => 'メールアドレスにエラーがあります。',

            'password.required' => 'パスワードは必須です。',
            'password.max' => 'パスワードは255文字以内で入力してください。',
            'password.confirmed' => 'パスワードとパスワード確認が一致しません。',
            'password.min' => 'パスワードは8文字以上で入力してください。',
            'password.regex' => 'パスワードに使用できる文字は半角英数字と記号です。',
            'password.*' => 'パスワードにエラーがあります。',

            'additional_mail_addresses.max' => '追加通知先アドレスは' . config('const.account_manage.ADD_MAIL_ADDRESS_MAX_COUNT') . '件まで登録できます。',
            'additional_mail_addresses.*.email' => '追加通知先アドレスの形式が不正です。',
            'additional_mail_addresses.*.max' => '追加通知先アドレスは255文字以内で入力してください。',
            'additional_mail_addresses.*.distinct' => '追加通知先アドレスに重複があります。',
        ];
    }
}
