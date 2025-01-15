<?php

namespace App\Http\Requests\RoleManage;

use Illuminate\Foundation\Http\FormRequest;

class PageSettingUpdateRequest extends FormRequest
{
    /**
     * 認可ロジック
     *
     * @return bool
     */
    public function authorize()
    {
        // 必要に応じて認可ロジックを追加
        return true;
    }

    /**
     * バリデーションルール
     *
     * @return array
     */
    public function rules()
    {
        return [
            'product_id' => 'required|string',
            'page_role_check' => 'nullable|boolean',
            'role_flags' => 'nullable|array',
            'role_flags.*.*.*' => 'nullable|boolean',
        ];
    }

    /**
     * エラーメッセージ（必要に応じてカスタマイズ）
     *
     * @return array
     */
    public function messages()
    {
        return [
            'product_id.required' => '設定に失敗しました。',
            'product_id.string' => '設定に失敗しました。',
            'page_role_check.boolean' => '設定に失敗しました。',
            'role_flags.array' => '設定に失敗しました。',
            'role_flags.*.*.*.boolean' => '設定に失敗しました。',
        ];
    }
}
