<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

use App\Models\iPAX_Client_Manage\D_SettingMail;

class D_SettingMailRepository implements D_SettingMailRepositoryInterface
{
    /**
     * 設定済のメールアドレスのデータを取得
     *
     * @param int $client_id    顧客ID
     * @return array
     */
    public function getMailSetting($client_id)
    {
        // 保存済みデータを取得
        $query = D_SettingMail::select(['client_id', 'mail_address']);
        // 顧客IDの指定がある場合は、条件を付けて取得
        if ($client_id) {
            $query->where('client_id', '=', $client_id);
        }
        return $query->get();
    }

    /**
     * 通知先メールアドレスの保存
     *
     * @param int $client_id        顧客ID
     * @param array $insert_data    挿入データ
     * @return void
     */
    public function saveMailSetting($client_id, $insert_data)
    {
        // 該当の顧客の登録済メールアドレスを一旦削除する
        $this->deleteMailSetting($client_id);

        // 入力された内容を保存し直す
        D_SettingMail::insert($insert_data);
    }

    /**
     * 指定の顧客IDの通知先メールアドレスのデータを削除する
     *
     * @param int $client_id    顧客ID
     * @return void
     */
    public function deleteMailSetting($client_id)
    {
        $query = D_SettingMail::where('client_id', '=', $client_id);
        $query->delete();
    }

}
