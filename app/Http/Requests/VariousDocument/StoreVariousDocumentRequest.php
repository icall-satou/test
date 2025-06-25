<?php

namespace App\Http\Requests\VariousDocument;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Storage;

class StoreVariousDocumentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'description' => 'nullable|string|max:' . config('const.various_document.DESCRIPTION_MAX_LENGTH'),
            'upload_file' => [
                'required',
                'file',
                'mimes:pdf',
                'max:' . config('const.MAX_FILE_SIZE_SINGLE') * 1024, //laravelのmaxの単位はバイト
                'unique:D_VariousDocument,file_name', // DBでのファイル名の重複チェック
                function ($attribute, $value, $fail) {
                    // Storageでのファイル名の重複チェック
                    $filename = $value->getClientOriginalName();
                    if (Storage::disk('public')->exists('various_document/' . $filename)) {
                        $fail('既に同名のファイルが存在します。');
                    }
                }
            ],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'description.max' => '説明は' . config('const.various_document.DESCRIPTION_MAX_LENGTH') . '文字以内で入力してください。',
            'upload_file.required' => 'ファイルアップロードは必須です。',
            'upload_file.file' => 'ファイルアップロードはファイルを選択してください。',
            'upload_file.mimes' => 'ファイルアップロードはPDFファイルを選択してください。',
            'upload_file.max' => 'ファイルサイズは' . config('const.MAX_FILE_SIZE_SINGLE') . 'MB以内で選択してください。',
            'upload_file.unique' => '既に同名のファイルが存在します。',
        ];
    }
}
