<?php

namespace App\Http\Requests\WarmupAddressGroup;

use Illuminate\Foundation\Http\FormRequest;

/**
 * 宛先アドレスグループ管理登録リクエスト
 */
class DeleteAddressGroupRequest extends FormRequest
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
            'id' => ['required', 'integer', 'exists:M_WarmupAddressGroup,id'],
        ];
    }

    /**
     * エラーメッセージ
     * @return array エラーメッセージ
     */
    public function messages()
    {
        return [
            'id.*' => '削除データが正しくありません。',
        ];
    }
}
