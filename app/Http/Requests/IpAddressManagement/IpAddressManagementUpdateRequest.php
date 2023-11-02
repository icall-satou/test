<?php

namespace App\Http\Requests\IpAddressManagement;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use App\Rules\IpAddressDuplicateRule;

class IpAddressManagementUpdateRequest extends FormRequest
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
            'hdn_AllowIpAddress' => ['required', 'string', 'ip', new IpAddressDuplicateRule($request->hdn_EditSettingId)],
            'hdn_Comment' => ['string', 'max:40', 'nullable']
        ];
    }

    /**
     *  バリデーション項目名定義
     * @return array
     */
    public function attributes()
    {
        return [
            'hdn_AllowIpAddress' => '許可IPアドレス',
            'hdn_Comment' => 'メモ'
        ];
    }

    /**
     * エラーメッセージ
     * @return array エラーメッセージ
     */
    public function messages()
    {
        $messages = [
            "hdn_AllowIpAddress.required" => "許可IPアドレス：未入力です。",
            "hdn_AllowIpAddress.ip" => "許可IPアドレス：IPアドレスを入力してください。",
            'hdn_Comment.max' => "メモ：40文字以下に設定してください。"
        ];

        return $messages;
    }
}
