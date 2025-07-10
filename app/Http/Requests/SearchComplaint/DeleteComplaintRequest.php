<?php

namespace App\Http\Requests\SearchComplaint;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class DeleteComplaintRequest extends FormRequest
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
     * バリデーションエラーのカスタムメッセージ
     *
     * @return array
     */
    public function messages()
    {
        return [
            'client_code.*' => '管理コードが正しくありません。',
            'mail_address.*' => 'メールアドレスが正しくありません。',
        ];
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
