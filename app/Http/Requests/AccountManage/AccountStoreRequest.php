<?php

namespace App\Http\Requests\AccountManage;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\Contracts\Validation\Validator;

class AccountStoreRequest extends FormRequest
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
        // RegisteredUserController.phpのstoreメソッドで定義しているルール
        // confirmedはそのフィールド名に_confirmationがつくフィールドと一致するかチェックする
        return [
            'name' => ['required', 'string', 'max:50'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:ipax_client_manage.D_ClientAccount'],
            'additional_mail_addresses' => ['nullable', 'array', 'max:' . config('const.account_manage.ADD_MAIL_ADDRESS_MAX_COUNT')], // 最大件数制限
            'additional_mail_addresses.*' => ['nullable', 'string', 'email', 'max:255', 'distinct'], // 各メールアドレスのバリデーション（重複チェック含む）
            'password' => ['required', 'max:255', 'confirmed', 'min:8', 'regex:/^[\x21-\x7E]+$/'], // 半角英数字および記号のみ許可
            'client_id' => ['required', 'integer', 'exists:ipax_client_manage.M_Client'],
            'role' => ['required', 'integer', Rule::in(array_values(config("const.ROLE_LIST")))],
            'memo' => ['nullable', 'string', 'max:150'],
        ];
    }

    /**
     * エラーメッセージ
     * @return array エラーメッセージ
     */
    public function messages()
    {
        $messages = [
            'name.required' => 'ログイン名は必須です。',
            'name.max' => 'ログイン名は50文字以内で入力してください。',
            'name.*' => 'ログイン名にエラーがあります。',
            'email.required' => 'メールアドレスは必須です。',
            'email.email' => 'メールアドレスの形式が不正です。',
            'email.max' => 'メールアドレスは255文字以内で入力してください。',
            'email.unique' => 'メールアドレスは既に使用されています。',
            'email.*' => 'メールアドレスにエラーがあります。',
            'additional_mail_addresses.max' => '追加通知先アドレスは' . config('const.account_manage.ADD_MAIL_ADDRESS_MAX_COUNT') . '件まで登録できます。',
            'additional_mail_addresses.*.email' => '追加通知先アドレスの形式が不正です。',
            'additional_mail_addresses.*.max' => '追加通知先アドレスは255文字以内で入力してください。',
            'additional_mail_addresses.*.distinct' => '追加通知先アドレスに重複があります。',
            'password.required' => 'パスワードは必須です。',
            'password.max' => 'パスワードは255文字以内で入力してください。',
            'password.confirmed' => 'パスワードとパスワード確認が一致しません。',
            'password.min' => 'パスワードは8文字以上で入力してください。',
            'password.regex' => 'パスワードに使用できる文字は半角英数字と記号です。',
            'password.*' => 'パスワードにエラーがあります。',
            'client_id.required' => '顧客の選択は必須です。',
            'client_id.*' => '顧客の選択にエラーがあります。',
            'role.required' => '権限は必須です。',
            'role.*' => '権限にエラーがあります。',
            'memo.max' => 'メモは150文字以内で入力してください。',
            'memo.*' => 'メモにエラーがあります。',
        ];

        return $messages;
    }

    /**
     * バリデーション失敗時の処理
     * バリデーション失敗時、検索条件保持のため
     * @param Validator $validator バリデーション
     * @return void
     * @throws ValidationException
     * */
    protected function failedValidation(Validator $validator)
    {
        // パスワードをセッションにフラッシュ
        session()->flash('password', $this->password);
        session()->flash('password_confirmation', $this->password_confirmation);

        // 親クラスのメソッドを呼び出して例外を投げる
        parent::failedValidation($validator);
    }
}
