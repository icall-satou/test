<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class ClientAnnouncementRequest extends FormRequest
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
            'client_message' => ["required", "string", "max:5000"],
        ];
    }

    /**
     * エラーメッセージ
     * @return array エラーメッセージ
     */
    public function messages()
    {
        $messages = [
            'client_message.required' => '「管理者通知」のメッセージを入力してください',
            'client_message.string' => '「管理者通知」のメッセージは文字列で入力してください',
            'client_message.max' => '「管理者通知」のメッセージは5,000字以内で入力してください',
        ];

        return $messages;
    }
}
