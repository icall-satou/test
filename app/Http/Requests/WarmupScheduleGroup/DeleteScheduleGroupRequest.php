<?php

namespace App\Http\Requests\WarmupScheduleGroup;

use Illuminate\Foundation\Http\FormRequest;

/**
 * スケジュールグループ管理削除リクエスト
 */
class DeleteScheduleGroupRequest extends FormRequest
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
            'id' => ['required', 'integer', 'exists:M_WarmupScheduleGroup,id'],
        ];
    }

    /**
     * Custom error messages.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'id.*' => '削除データが正しくありません。',
        ];
    }
}
