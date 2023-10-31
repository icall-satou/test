<?php

namespace App\Http\Requests\IpAddressManagement;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use App\Rules\IpAddressDuplicateRule;

class IpAddressManagementRequest extends FormRequest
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
    public function rules(Request $request)
    {
        return [
            'txt_AllowIpAddress' => ['required', 'string', 'ip', new IpAddressDuplicateRule($request->hdn_EditSettingId)],
            'txt_Comment' => ['string', 'max:40', 'nullable']
        ];
    }

    /**
     *  バリデーション項目名定義
     * @return array
     */
    public function attributes()
    {
        return [
            'txt_AllowIpAddress' => '許可IPアドレス',
            'txt_Comment' => 'メモ'
        ];
    }

    /**
     * エラーメッセージ
     * @return array エラーメッセージ
     */
    public function messages()
    {
        $messages = [
            "txt_AllowIpAddress.required" => "許可IPアドレス：未入力です。",
            "txt_AllowIpAddress.ip" => "許可IPアドレス：IPアドレスを入力してください。",
            'txt_Comment.max' => "メモ：40文字以下に設定してください。"
        ];

        return $messages;
    }
}
