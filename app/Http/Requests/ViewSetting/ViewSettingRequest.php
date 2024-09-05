<?php

namespace App\Http\Requests\ViewSetting;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Schema;

class ViewSettingRequest extends FormRequest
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
            'client_data' => 'array',
            'client_data.*' => function ($attribute, $value, $fail) {
                $column = explode('.', $attribute)[1]; // .区切りでデータが渡ってくるため
                if (!Schema::hasColumn('M_Client', $column)) {
                    $fail('更新に失敗しました。');
                }
            },

            'client_code_data' => 'array',
            'client_code_data.*' => 'array',
            'client_code_data.*.*' => function ($attribute, $value, $fail) {
                $parts = explode('.', $attribute); // .区切りでデータが渡ってくるため
                $column = end($parts); // 最後の要素（カラム名）を取得
                if (!Schema::hasColumn('M_ClientCode', $column)) {
                    $fail('更新に失敗しました。');
                }
            },
        ];
    }

    /**
     * エラーメッセージ
     * @return array エラーメッセージ
     */
    public function messages()
    {
        $messages = [
            "*." => "更新に失敗しました。",
        ];

        return $messages;
    }
}
