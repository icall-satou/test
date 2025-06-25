<?php

namespace App\Http\Requests\SearchComplaint;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class BulkDeleteComplaintRequest extends FormRequest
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
            'where_param' => 'required|array',
            'where_param.mail_address' => 'nullable|string',
            'where_param.ins_date' => 'nullable|array',
            'where_param.ins_date.from' => 'nullable|string',
            'where_param.ins_date.to' => 'nullable|string',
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
            'where_param.*' => '検索条件：不正な入力です。',
            'where_param.mail_address.*' => '検索条件（メールアドレス）：不正な入力です。',
            'where_param.ins_date.*' => '検索条件（苦情判定日時）：不正な入力です。',
            'where_param.ins_date.from.*' => '検索条件（苦情判定日時 from）：不正な入力です。',
            'where_param.ins_date.to.*' => '検索条件（苦情判定日時 to）：不正な入力です。',
        ];
    }

    /**
     * 前処理
     *
     * 検索条件配列をリクエストにマージ
     * @return void
     */
    protected function prepareForValidation()
    {
        $this->merge([
            'where_param' => json_decode($this->where_param, true),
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
