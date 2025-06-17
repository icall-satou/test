<?php

namespace App\Http\Requests\WarmupSetting;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * ウォームアップ設定リクエスト
 */
class WarmupSettingRequest extends FormRequest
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
            'local_part' => ['required', 'string', 'max:50', 'regex:/^[a-zA-Z0-9]+$/'],
            'from_domain' => ['required', 'string'],
            'address_group_id' => ['required', 'integer', 'exists:M_WarmupAddressGroup,id'],
            'mail_content_group_id' => ['required', 'integer', 'exists:M_WarmupMailContentGroup,id'],
            'schedule_group_id' => ['required', 'integer', 'exists:M_WarmupScheduleGroup,id'],
            'start_date' => ['required', 'date', 'date_format:Y-m-d', 'after_or_equal:today'],
        ];
    }

    /**
     * エラーメッセージ
     *
     * @return array エラーメッセージ
     */
    public function messages()
    {
        return [
            'local_part.required' => 'ローカルパート：値を設定してください',
            'local_part.max' => 'ローカルパート：50文字以内で入力してください',
            'local_part.regex' => 'ローカルパート：英数字で入力してください',
            'from_domain.required' => 'FROMドメイン：項目が選択されていません',
            'address_group_id.required' => '宛先アドレスグループ：項目が選択されていません',
            'mail_content_group_id.required' => 'メール内容グループ：項目が選択されていません',
            'schedule_group_id.required' => 'スケジュールグループ：項目が選択されていません',
            'start_date.required' => '開始日：値を設定してください',
            'start_date.date' => '開始日：不正な入力です',
            'start_date.date_format' => '開始日：不正な入力です',
            'start_date.after_or_equal' => '開始日：今日以降の年月日を指定してください',
        ];
    }
}
