<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class AnnouncementRequest extends FormRequest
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
            'announcement_title' => ["required", "string", "max:50"],
            'announcement_message' => ["required", "string", "max:10000"],
        ];
    }

    /**
     * エラーメッセージ
     * @return array エラーメッセージ
     */
    public function messages()
    {
        $messages = [
            'announcement_title.required' => 'お知らせタイトルを入力してください',
            'announcement_title.string' => 'お知らせタイトルは文字列で入力してください',
            'announcement_title.max' => 'お知らせタイトルは50文字以内で入力してください',
            'announcement_message.required' => 'お知らせ内容を入力してください',
            'announcement_message.string' => 'お知らせ内容は文字列で入力してください',
            'announcement_message.max' => 'お知らせ内容は10000文字以内で入力してください',
        ];

        return $messages;
    }
}
