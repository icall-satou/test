<?php

namespace App\Http\Requests\ClientManage;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClientManage extends FormRequest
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
        return [];
    }

    /**
     * エラーメッセージ
     * @return array エラーメッセージ
     */
    public function messages()
    {
        $messages = [];

        return $messages;
    }

}
