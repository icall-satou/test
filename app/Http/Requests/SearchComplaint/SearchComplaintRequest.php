<?php

namespace App\Http\Requests\SearchComplaint;

use Illuminate\Foundation\Http\FormRequest;

class SearchComplaintRequest extends FormRequest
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
            'mail_address' => 'nullable|string|max:255',
            'ins_date.from' => 'nullable|date_format:Y-m-d H:i',
            'ins_date.to' => 'nullable|date_format:Y-m-d H:i|after_or_equal:ins_date.from',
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
            'mail_address.string' => 'メールアドレスは文字列で入力してください。',
            'mail_address.max' => 'メールアドレスは255文字以内で入力してください。',
            'ins_date.from.date_format' => '苦情判定日時（From）の形式が正しくありません。',
            'ins_date.to.date_format' => '苦情判定日時（To）の形式が正しくありません。',
            'ins_date.to.after_or_equal' => '苦情判定日時（To）は苦情判定日時（From）以降の日時を指定してください。',
        ];
    }
}
