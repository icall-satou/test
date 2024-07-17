<?php

namespace App\Http\Requests\CsvCleaning;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Rules\MultipleEmailAddressRule;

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

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = ['array'];

        if (empty($this->input('action_no')) && $this->isMethod('post')) {
            array_unshift($rules, 'required');
        }

        return [
            'from_address' => [new MultipleEmailAddressRule("Fromアドレス："), 'max:' . config("const.csv_cleaning.CLEANING_CSV_MAILADDRESS_SIZE")],
            'mailaddress_column' => ['integer', 'min:1', 'max:999'],
            'csvfile_upload' => $rules,
            'csvfile_upload.*' => ['file', 'mimes:csv,txt'],
            'resultnotice_address' => [new MultipleEmailAddressRule("結果通知先アドレス："), 'max:500'],
            'dlkey_input_type' => ['nullable', 'integer', Rule::in(array_keys(config("const.csv_cleaning.DLKEY_INPUT_TYPE_RADIO_LIST")))],
        ];
    }

    /**
     * エラーメッセージ
     * @return array エラーメッセージ
     */
    public function messages()
    {
        $messages = [
            "from_address.max" => "Fromアドレス：" . config("const.csv_cleaning.CLEANING_CSV_MAILADDRESS_SIZE") . "文字以内で入力してください。",
            "mailaddress_column.*" => "メールアドレス記載列：メールアドレス記載列を1～999数値で入力してください。",
            "csvfile_upload.required" => "ファイルアップロード：CSVアップロードファイルを選択してください。",
            "csvfile_upload.*.*" => "ファイルアップロード：拡張子が.csvまたは.txtのファイルを選択してください。",
            "resultnotice_address.max" => "結果通知先アドレス：500文字以内で入力してください。",
            "dlkey_input_type.*" => "DLKey入力：不正な入力です。",
        ];

        return $messages;
    }
}
