<?php
// ------------------------------------------------------
// IPアドレス許可設定で、登録・更新しようとしているIPアドレスが他設定と重複していないか判定する
// ------------------------------------------------------

namespace App\Rules;

use App\Repositories\iPAX_Client_Manage\Client\D_ClientAllowIPRepository;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class IpAddressDuplicateRule implements Rule
{
    protected $D_ClientAllowIP_repository;

    private $clientId;          // 顧客ID
    private $editSettingId;     // 設定ID

    public function __construct($edit_setting_id = 0)
    {
        $this->D_ClientAllowIP_repository = new D_ClientAllowIPRepository;

        $user = Auth::user();
        $this->clientId = $user->client_id;         // 顧客ID

        $this->editSettingId = $edit_setting_id;    // 設定ID
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string   $attribute
     * @param  mixed    $value
     * @return bool     $validation_return_value    true    : バリデーション通る
     *                                              false   : バリデーションエラー
     */
    public function passes($attribute, $value)
    {
        // 入力したIPアドレスが該当顧客の他設定と重複していないかどうか判定
        $duplicate_flag = $this->D_ClientAllowIP_repository->checkDuplicateIp($this->clientId, $value, $this->editSettingId);

        return $duplicate_flag;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return '許可IPアドレス：他設定とIPアドレスの登録が重複しています。';
    }
}
