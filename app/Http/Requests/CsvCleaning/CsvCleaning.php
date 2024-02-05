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
        return [
            'from_address' => [new MultipleEmailAddressRule("Fromアドレス："), 'max:' . config("const.csv_cleaning.CLEANING_CSV_MAILADDRESS_SIZE")],
            'mailaddress_column' => ['integer', 'min:1', 'max:999'],
            'csvfile_upload' => ['array'],
            'csvfile_upload.*' => ['file', 'mimes:csv,txt'],
            'resultnotice_address' => [new MultipleEmailAddressRule("結果通知先アドレス："), 'max:500'],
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
            "csvfile_upload.*.*" => "ファイルアップロード：CSVアップロードファイルを設定してください。",
            "resultnotice_address.max" => "結果通知先アドレス：500文字以内で入力してください。",
        ];

        return $messages;
    }
}
