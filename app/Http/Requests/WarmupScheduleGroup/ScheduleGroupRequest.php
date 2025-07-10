<?php

/**
 * スケジュールグループ管理登録リクエスト
 *
 * @category FormRequest
 * @package  App\Http\Requests\WarmupScheduleGroup
 * @author   ー
 * @license  MIT
 * @link
 */

namespace App\Http\Requests\WarmupScheduleGroup;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * スケジュールグループ管理登録リクエスト
 *
 * @category FormRequest
 * @package  App\Http\Requests\WarmupScheduleGroup
 */
class ScheduleGroupRequest extends FormRequest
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
        $id = $this->input('id', '');

        $groupNameRule = Rule::unique('M_WarmupScheduleGroup', 'group_name')
            ->where(function ($query) {
                return $query->where('is_updated', 0)
                    ->where('is_deleted', 0);
            });
        if ($id) {
            $groupNameRule->ignore($id);
        }

        return [
            'group_name' => ['required', 'string', 'max:20', $groupNameRule],
            'times' => 'required|array|min:1',
            'times.*' => 'required|array|min:1',
            'times.*.*' => 'nullable|date_format:H:i',
            'wait_time' => 'required|array',
            'wait_time.*' => 'nullable|integer|max:999|min:0',
            'send_limit' => 'required|array',
            'send_limit.*' => 'nullable|integer|max:999|min:0',
            'hourly_limit' => 'required|array',
            'hourly_limit.*' => 'nullable|integer|max:999|min:0',
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        $this->merge([
            'id' => $this->route('id'),
        ]);
    }

    /**
     * Custom attribute names.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'group_name' => 'グループ名',
            'times.*' => '配信開始時間',
            'wait_time.*' => '待機時間',
            'send_limit.*' => '1送信処理通数',
            'hourly_limit.*' => '時間ごとの送信上限',
        ];
    }

    /**
     * Custom error messages.
     *
     * @return array
     */
    public function messages()
    {
        $messages = [
            'group_name.required' => 'グループ名：値を設定してください。',
            'group_name.max' => 'グループ名：20文字以内で入力してください。',
            'group_name.unique' => 'グループ名：このグループ名は既に登録されています。',
        ];

        // 最大30日分のメッセージを事前に定義
        $fields = ['times', 'wait_time', 'send_limit', 'hourly_limit'];
        $validationTypes = ['required', 'integer', 'max', 'min', 'date_format'];

        for ($day = 1; $day <= 30; $day++) {
            $index = $day - 1;
            $dayMessage = $day . '日目でエラーが発生しました。';

            foreach ($fields as $field) {
                foreach ($validationTypes as $type) {
                    $messages["$field.$index.$type"] = $dayMessage;
                }

                // times配列の2次元目のエラーメッセージ
                if ($field === 'times') {
                    for ($timeIndex = 0; $timeIndex < 10; $timeIndex++) {
                        $messages["times.$index.$timeIndex.date_format"] = $dayMessage;
                    }
                }
            }
        }

        // デフォルトメッセージ
        $messages['*'] = ':attribute：エラーが発生しました。';

        return $messages;
    }
}
