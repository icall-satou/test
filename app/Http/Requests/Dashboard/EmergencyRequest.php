<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class EmergencyRequest extends FormRequest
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
            'emergency_message' => ["required", "string", "max:10000"],
        ];
    }

    /**
     * エラーメッセージ
     * @return array エラーメッセージ
     */
    public function messages()
    {
        $messages = [
            'emergency_message.required' => '「緊急連絡事項」のメッセージを入力してください',
            'emergency_message.string' => '「緊急連絡事項」のメッセージは文字列で入力してください',
            'emergency_message.max' => '「緊急連絡事項」のメッセージは10000文字以内で入力してください',
        ];

        return $messages;
    }
}
