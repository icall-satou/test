<?php

namespace App\Http\Requests\SearchBounce;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class BulkDeleteBounceRequest extends FormRequest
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
            'where_param' => 'required|array',
            'where_param.mail_address' => 'nullable|string',
            'where_param.send_date' => 'nullable|array',
            'where_param.send_date.from' => 'nullable|string',
            'where_param.send_date.to' => 'nullable|string',
            'where_param.type' => 'nullable|string',
            'where_param.sub_type' => 'nullable|string',
            'where_param.simple_error' => 'nullable|string',
            'data_count' => 'required|integer',
        ];
    }

    /**
     * エラーメッセージ
     * @return array エラーメッセージ
     */
    public function messages()
    {
        $messages = [
            "data_count.*" => "削除するメールアドレス数：不正な入力です。",
            "where_param.*" => "検索条件：不正な入力です。",
            "where_param.mail_address.*" => "検索条件（メールアドレス）：不正な入力です。",
            "where_param.send_date.*" => "検索条件（バウンス判定日時）：不正な入力です。",
            "where_param.send_date.from.*" => "検索条件（バウンス判定日時 from）：不正な入力です。",
            "where_param.send_date.to.*" => "検索条件（バウンス判定日時 to）：不正な入力です。",
            "where_param.type.*" => "検索条件（バウンスタイプ）：不正な入力です。",
            "where_param.sub_type.*" => "検索条件（ステータス）：不正な入力です。",
            "where_param.simple_error.*" => "検索条件（送信管理）：不正な入力です。",
        ];

        return $messages;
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
