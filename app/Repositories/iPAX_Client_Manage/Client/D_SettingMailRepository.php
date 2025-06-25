<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

use App\Models\iPAX_Client_Manage\D_SettingMail;

class D_SettingMailRepository implements D_SettingMailRepositoryInterface
{
    /**
     * 設定済のメールアドレスのデータを取得
     *
     * @param   string  $client_code    顧客コード
     * @return  array                   メールアドレス一覧データ
     */
    public function getMailSetting($client_code)
    {
        // 保存済みデータを取得
        $query = D_SettingMail::select(['client_id', 'client_code', 'mail_address']);
        // 顧客コードの指定がある場合は、条件を付けて取得
        if ($client_code) {
            $query->where('client_code', '=', $client_code);
        }
        return $query->get();
    }

    /**
     * 通知先メールアドレスの保存
     *
     * @param   string  $client_code    顧客コード
     * @param   array   $insert_data    挿入データ
     * @return  void
     */
    public function saveMailSetting($client_code, $insert_data)
    {
        // 該当顧客コードの登録済メールアドレスを一旦削除する
        $this->deleteMailSetting($client_code);

        // 入力された内容を保存し直す
        D_SettingMail::insert($insert_data);
    }

    /**
     * 指定の顧客コードの通知先メールアドレスのデータを削除する
     *
     * @param   string  $client_code    顧客コード
     * @return  void
     */
    public function deleteMailSetting($client_code)
    {
        $query = D_SettingMail::where('client_code', '=', $client_code);
        $query->delete();
    }
}
