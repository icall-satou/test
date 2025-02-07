<?php

namespace App\Http\Requests\SettingOpt;

use App\Libs\CommonStringClass;
use App\Repositories\filter\OptSettingSesDomainListRepository;
use App\Rules\SesDomainListRule;
use App\Rules\SesInstanceListRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SettingOptUpdateRequest extends FormRequest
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
        $return_rules = [];

        // オプトアウト形式のバリデーション設定
        $return_rules['opt_out_method'] = ['integer', Rule::in(array_keys(config("const.setting_opt.OPT_OUT_METHOD")))];

        // 対象インスタンスのFromドメインリストを取得する
        $select_ses_instance = $this->input('sel_ses_instance');    // 指定回線の値を取得
        $client_code = $this->input('client_code');                 // 顧客コードを取得
        $optSettingSesDomainList_repository = new OptSettingSesDomainListRepository();
        $domain_list_object = $optSettingSesDomainList_repository->getDomainListByInstance($client_code, $select_ses_instance);

        // 指定回線のバリデーションを設定
        $return_rules['sel_ses_instance'] = [new SesInstanceListRule($domain_list_object)];

        // 各キャリアのFromドメインのバリデーション設定
        if ($domain_list_object->count() !== 0) {
            foreach (config('const.CARRIER_LIST') as $key => $carrier) {
                // 各キャリアに設定したFromドメインを取得
                $carrier_name = CommonStringClass::replacePeriodToUnderscore($carrier);         // name属性部分の「.」は「_」に変換されるため、合わせる
                $sel_domain_list_name = 'sel_domain_list_' . $select_ses_instance . $carrier_name;  // name属性取得
                $return_rules[$sel_domain_list_name] = ['required', new SesDomainListRule($domain_list_object, $carrier)];
            }
        }

        // 緊急ドメインのバリデーション設定
        $emergency_domain_list_name = 'emergency_domain_' . $select_ses_instance;

        // 転送機能が有効の場合、緊急ドメインを必須にする
        $transfer_flag = $this->input('transfer_flag');
        if ($transfer_flag) {
            $return_rules[$emergency_domain_list_name][] = 'required';
        }

        $return_rules[$emergency_domain_list_name][] = 'array';

        $return_rules[$emergency_domain_list_name . '.*'] = 'string|distinct';

        return $return_rules;
    }

    /**
     *  バリデーション項目名定義
     * @return array
     */
    public function attributes()
    {
        return [
            'opt_out_method' => 'オプトアウト形式'
        ];
    }

    /**
     * エラーメッセージ
     * @return array エラーメッセージ
     */
    public function messages()
    {
        // オプトアウト形式のエラーメッセージ
        $messages = [
            "opt_out_method.*" => "オプトアウト形式：不正な入力です。",
            'emergency_domain_*.required' => '緊急ドメイン 設定が空です。',
            'emergency_domain_*.distinct' => '緊急ドメインに重複があります。',
            'emergency_domain_*.string' => '緊急ドメインに無効な値が含まれています。',
            'emergency_domain_*.array' => '緊急ドメインに無効な値が含まれています。',
        ];

        // 各キャリアのFromドメインのバリデーション設定
        $select_ses_instance = $this->input('sel_ses_instance'); // 指定回線の値を取得
        foreach (config('const.CARRIER_LIST') as $key => $carrier) {
            // 各キャリアに設定したFromドメインを取得
            $carrier_name = CommonStringClass::replacePeriodToUnderscore($carrier);         // name属性部分の「.」は「_」に変換されるため、合わせる
            $sel_domain_list_name = 'sel_domain_list_' . $select_ses_instance . $carrier_name;  // name属性取得

            // requiredエラー
            $error_item_name = $sel_domain_list_name . ".required";
            $messages[$error_item_name] = 'Fromドメイン設定：「' . $carrier . '」のFormドメイン設定が空です。';
        }

        return $messages;
    }
}
