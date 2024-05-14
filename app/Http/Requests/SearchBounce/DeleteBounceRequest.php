<?php

namespace App\Http\Requests\SearchBounce;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class DeleteBounceRequest extends FormRequest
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
            'client_code' => 'required|string',
            'mail_address' => 'required|email',
        ];
    }

    /**
     * エラーメッセージ
     * @return array エラーメッセージ
     */
    public function messages()
    {
        $messages = [
            'client_code.*' => '管理コードが正しくありません。',
            'mail_address.*' => 'メールアドレスが正しくありません。',
        ];

        return $messages;
    }

    /**
     * 前処理
     * パスパラメーターをリクエストにマージ
     * @return void
     */
    protected function prepareForValidation()
    {
        $this->merge([
            'client_code' => $this->route('client_code'),
        ]);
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
        // バリデーション失敗のフラグをセッションに保存
        session()->flash('validation_failed', true);

        // 親クラスの例外をスロー
        throw new ValidationException($validator);
    }
}
