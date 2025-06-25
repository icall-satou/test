<?php

namespace App\Http\Requests\FromDomainGroupManage;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegistRequest extends FormRequest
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
        $rules = [
            'group_name' => ['required', 'string'],
            'from_domain_list_text' => ['required', 'string'],
            'from_domain_list.*' => ['distinct', 'required', 'domain'],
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
            "from_domain_list.*" => "FROMドメイン",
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
            'group_name.required' => 'グループ名が未入力です',
            'group_name.*' => 'グループ名の入力が不正です',
            'from_domain_list_text.required' => 'FROMドメインが未入力です',
            'from_domain_list_text.*' => 'FROMドメインの入力が不正です',
        ];

        if (!empty($this->from_domain_list)) {
            foreach ($this->from_domain_list as $i => $from_domain) {
                $messages["from_domain_list.{$i}.distinct"] = "FROMドメイン".($i+1)."行目の入力は重複しています。";
                $messages["from_domain_list.{$i}.domain"] = "FROMドメイン".($i+1)."行目の入力はドメインではありません。";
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

        // ドメインリストデータを整形
        $tmp_from_domain_list = str_replace(array("\r\n", "\r", "\n", "\\r\\n", "\\r", "\\n"), "\\n", $ret['from_domain_list_text']);
        $tmp_from_domain_list = explode("\\n", $tmp_from_domain_list);
        $tmp_from_domain_list = array_map('trim', $tmp_from_domain_list);
        // 空要素を除外する
        $tmp_from_domain_list = array_filter($tmp_from_domain_list, 'strlen');
        // ドメインを全て小文字に統一する
        $tmp_from_domain_list = array_map('strtolower', $tmp_from_domain_list);

        $this->from_domain_list = $tmp_from_domain_list;

        $ret['from_domain_list'] = $tmp_from_domain_list;

        return $ret;
    }

}
