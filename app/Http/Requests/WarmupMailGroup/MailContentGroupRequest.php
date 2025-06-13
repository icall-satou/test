<?php

namespace App\Http\Requests\WarmupMailGroup;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * メール内容グループ管理登録リクエスト
 */
class MailContentGroupRequest extends FormRequest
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
        // 編集時のID取得（hiddenフィールドから）
        $id = $this->input('id', '');

        // グループ名の重複チェックルール
        $groupNameRule = Rule::unique('M_WarmupMailContentGroup', 'group_name')
            ->where(function ($query) {
                return $query->where('is_updated', 0)
                    ->where('is_deleted', 0);
            });

        // IDがある場合のみignoreを適用（編集時）
        if ($id) {
            $groupNameRule->ignore($id);
        }

        return [
            'group_name' => ['required', 'string', 'max:20', $groupNameRule],
            'mail_content_text' => ['required', 'string', 'max:10000'],
        ];
    }

    /**
     * 前処理
     * パラメータがバリデーションチェックを通らないため
     * @return void
     */
    public function prepareForValidation()
    {
        $this->merge([
            'id' => $this->route('id'),
        ]);
    }

    /**
     * 名称
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'mail_content_text' => 'メール内容',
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
            'group_name.required' => 'グループ名：値を設定してください。',
            'group_name.max' => 'グループ名：20文字以内で入力してください。',
            'group_name.unique' => 'グループ名：このグループ名は既に登録されています。',
            'mail_content_text.required' => 'メール内容：値を設定してください。',
            'mail_content_text.max' => 'メール内容：1万文字以内で入力してください。',
        ];
    }
}
