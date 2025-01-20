<?php

namespace App\Http\Requests\CsvCleaning;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Rules\MultipleEmailAddressRule;
use App\Rules\MXrecordRule;
use App\Rules\TXTrecordRule;
use App\Rules\WhoisRule;

class CsvCleaning extends FormRequest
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

    public function __construct() {}

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $csvfile_rule = ['array']; // csvファイルのチェック
        $from_address_rule = ['array']; // FROMアドレスのチェック
        $resultnotice_address_rule = ['array']; // 結果通知アドレスのチェック
        $mail_address_size = config("const.csv_cleaning.CLEANING_CSV_MAILADDRESS_SIZE"); // アドレスの最大文字数

        if (empty($this->input('action_no')) && $this->isMethod('post')) {
            // post送信の場合、必須チェックを追加
            array_unshift($csvfile_rule, 'required');

            if ($this->input('dlkey_input_type') ?? '' === (string)config('const.csv_cleaning.DLKEY_INPUT_TYPE_ON')) {
                // DLKey入力がオンの場合
                array_unshift($resultnotice_address_rule, 'required');
            } else {
                // DLKey入力がオフの場合
                array_unshift($resultnotice_address_rule, 'nullable');
            }

            // FROMアドレスの必須チェック 「DB照合のみ」以外の場合
            if ($this->input('cleaning_processtype') && $this->input('cleaning_processtype') !== (string)config('const.csv_cleaning.CLEANING_PROCESSTYPE_LIST_DBONLY')) {
                array_unshift($from_address_rule, 'required');
            }
        }

        return [
            'from_address_size' => ['max:' . $mail_address_size],
            'from_address' => array_merge($from_address_rule, [
                'bail', // 1つのルールが失敗した場合、他のルールは実行されない
                new MultipleEmailAddressRule("Fromアドレス"), // メールアドレス形式のチェック
                new WhoisRule($this->input('client_code')), // WHOISレコードのチェック
                new MXrecordRule(), // MXレコードのチェック
                new TXTrecordRule($this->input('client_code')), // TXTレコードのチェック
            ]),
            'mailaddress_column' => ['integer', 'min:1', 'max:999'],
            'csvfile_upload' => $csvfile_rule,
            'csvfile_upload.*' => ['file', 'mimes:csv,txt'],
            'resultnotice_address_size' => ['max:' . $mail_address_size],
            'resultnotice_address' =>  array_merge($resultnotice_address_rule, [new MultipleEmailAddressRule("結果通知先アドレス")]),
            'dlkey_input_type' => ['nullable', 'integer', Rule::in(array_keys(config("const.csv_cleaning.DLKEY_INPUT_TYPE_RADIO_LIST")))],
            'is_claim_excluded' => ['nullable', 'integer', Rule::in(array_keys(config("const.csv_cleaning.IS_CLAIM_EXCLUDED_RADIO_LIST")))],
        ];
    }

    /**
     * エラーメッセージ
     * @return array エラーメッセージ
     */
    public function messages()
    {
        $messages = [
            "from_address.required" => "Fromアドレス：メールアドレス形式が不正です。",
            "from_address.array" => "Fromアドレス：メールアドレス形式が不正です。",
            "from_address_size.max" => "Fromアドレス：:max文字以内で入力してください。",
            "mailaddress_column.*" => "メールアドレス記載列：メールアドレス記載列を1～999数値で入力してください。",
            "csvfile_upload.required" => "ファイルアップロード：CSVアップロードファイルを選択してください。",
            "csvfile_upload.*.*" => "ファイルアップロード：拡張子が.csvまたは.txtのファイルを選択してください。",
            "resultnotice_address.required" => "結果通知先アドレス：メールアドレス形式が不正です。",
            "resultnotice_address.array" => "結果通知先アドレス：メールアドレス形式が不正です。",
            "resultnotice_address_size.max" => "結果通知先アドレス：:max文字以内で入力してください。",
            "dlkey_input_type.*" => "DLKey入力：不正な入力です。",
            "is_claim_excluded.*" => "クレームアドレス疑惑を除外：不正な入力です。",
        ];

        return $messages;
    }

    /**
     * 前処理
     *
     * fromアドレスと結果通知先アドレスを配列に変換する
     * @return void
     */
    protected function prepareForValidation()
    {
        $this->merge([
            'from_address_size' => $this->from_address,
            'from_address' => $this->convertToArray($this->from_address),
            'resultnotice_address_size' => $this->resultnotice_address,
            'resultnotice_address' => $this->convertToArray($this->resultnotice_address),
        ]);
    }

    /**
     * 後処理
     *
     * fromアドレスと結果通知先アドレスを文字列に戻す
     * @return void
     */
    protected function passedValidation()
    {
        $this->merge([
            'from_address' => $this->from_address ? implode("\n", $this->from_address) : null,
            'resultnotice_address' => $this->resultnotice_address ? implode("\n", $this->resultnotice_address) : null,
        ]);
    }

    /**
     * 文字列を配列に変換する
     *
     * @param string|null $input
     * @return array
     */
    private function convertToArray($input)
    {
        if (is_null($input)) {
            return [];
        }
        // array_mapで配列の各要素にtrim関数を適用し、空白文字を削除 " "を""に変換
        // array_filterで""の要素を削除
        return array_filter(array_map('trim', explode("\n", $input)));
    }
}
