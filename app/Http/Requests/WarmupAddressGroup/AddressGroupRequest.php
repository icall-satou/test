<?php

namespace App\Http\Requests\WarmupAddressGroup;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * 宛先アドレスグループ管理登録リクエスト
 */
class AddressGroupRequest extends FormRequest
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
        // 編集時のID取得（hiddenフィールドから）
        $id = $this->input('id', '');

        // グループ名の重複チェックルール
        $group_name_rule = Rule::unique('M_WarmupAddressGroup', 'group_name')
            ->where(function ($query) {
                // 更新フラグが0で、削除フラグが0の重複チェック
                return $query->where('is_updated', 0)
                    ->where('is_deleted', 0);
            });

        // IDがある場合のみignoreを適用（編集時）
        if ($id) {
            $group_name_rule->ignore($id);
        }

        $rules = [
            'group_name' => [
                'required',
                'string',
                'max:20',
                $group_name_rule
            ],
            'mail_address_list_text' => ['required', 'string'],
            'mail_address_list' => ['max:100'],
            'mail_address_list.*' => ['distinct', 'required', 'email'],
        ];

        return $rules;
    }

    /**
     * 名称
     * @return array 名称
     */
    public function attributes()
    {
        $attr = [
            "mail_address_list.*" => "宛先アドレス",
        ];

        return $attr;
    }

    /**
     * エラーメッセージ
     * @return array エラーメッセージ
     */
    public function messages()
    {
        $messages = [
            'group_name.required' => 'グループ名：値を設定してください。',
            'group_name.max' => 'グループ名：20文字以内で入力してください。',
            'group_name.unique' => 'グループ名：このグループ名は既に登録されています。',
            'group_name.*' => 'グループ名：入力が不正です。',
            'mail_address_list_text.required' => '宛先アドレス：値を設定してください。',
            'mail_address_list_text.*' => '宛先アドレス：入力が不正です。',
            'mail_address_list.max' => '宛先アドレス：最大100件までしか登録できません。',
        ];

        if (!empty($this->mail_address_list)) {
            foreach ($this->mail_address_list as $i => $mail_address) {
                $messages["mail_address_list.{$i}.distinct"] = "宛先アドレス" . ($i + 1) . "行目：重複しています。";
                $messages["mail_address_list.{$i}.email"] = "宛先アドレス" . ($i + 1) . "行目：メールアドレスではありません。";
            }
        }

        return $messages;
    }

    /**
     * validation前に対象となるデータを加工、成型する。
     * 基底クラスの関数をoverride
     *
     * @return array
     */
    public function validationData()
    {
        $ret = $this->all();

        // メールアドレスリストデータを整形
        $tmp_mail_address_list = str_replace(array("\r\n", "\r", "\n", "\\r\\n", "\\r", "\\n"), "\\n", $ret['mail_address_list_text']);
        $tmp_mail_address_list = explode("\\n", $tmp_mail_address_list);
        $tmp_mail_address_list = array_map('trim', $tmp_mail_address_list);
        // 空要素を除外する
        $tmp_mail_address_list = array_filter($tmp_mail_address_list, 'strlen');
        // メールアドレスを全て小文字に統一する
        $tmp_mail_address_list = array_map('strtolower', $tmp_mail_address_list);

        $this->mail_address_list = $tmp_mail_address_list;

        $ret['mail_address_list'] = $tmp_mail_address_list;

        return $ret;
    }

    /**
     * 前処理
     * パラメータがバリデーションチェックを通らないため
     * @return void
     */
    public function prepareForValidation()
    {
        $this->merge([
            'id' => $this->route('id'), // 編集時のID取得（パラメータから）
        ]);
    }
}
