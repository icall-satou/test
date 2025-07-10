<?php

namespace App\Http\Requests\VariousDocument;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Storage;

class EditVariousDocumentRequest extends FormRequest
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
        $rules = [
            'description' => 'nullable|string|max:' . config('const.various_document.DESCRIPTION_MAX_LENGTH'),
            'id' => 'required|exists:D_VariousDocument,id',
        ];

        // ファイルアップロードが送られてきているか確認
        if ($this->hasFile('upload_file')) {
            // ファイルが送られてきている場合はファイルのバリデーションを行い、重複チェックは行わない
            $rules['upload_file'] = [
                'file',
                'mimes:pdf',
                'max:' . config('const.MAX_FILE_SIZE_SINGLE') * 1024, //laravelのmaxの単位はバイト
            ];
        }

        return $rules;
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
            'upload_file.file' => 'ファイルアップロードはファイルを選択してください。',
            'upload_file.mimes' => 'ファイルアップロードはPDFファイルを選択してください。',
            'upload_file.max' => 'ファイルサイズは' . config('const.MAX_FILE_SIZE_SINGLE') . 'MB以内で選択してください。',
            'upload_file.*' => '更新に失敗しました。',
            'id.*' => '更新に失敗しました。',
        ];
    }
}
