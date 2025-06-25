<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

use App\Models\iPAX_Client_Manage\D_Setting;

class D_SettingRepository implements D_SettingRepositoryInterface
{
    /**
     * 保存済みの各種設定データを取得
     *
     * @param   string  $client_code    顧客コード
     * @return  void
     */
    public function getSetting($client_code)
    {
        $query = D_Setting::select(
            'client_id',
            'client_code',
            'email_notification',
            'docomo_rate',
            'au_rate',
            'softbank_rate',
            'i_softbank_rate',
            'icloud_rate',
            'gmail_rate',
            'yahoo_rate',
            'other_rate',
            'email_notification_threshold',
            'docomo_without_spam_flag',
            'icloud_without_spam_flag',
            'gmail_without_spam_flag',
            'yahoo_without_spam_flag',
            'other_without_spam_flag'
        );
        // 顧客コードの指定がある場合は、条件を付けて取得
        if ($client_code) {
            $query->where('client_code', '=', $client_code);
            return $query->first();
        } else {
            return $query->get();
        }
    }

    /**
     * 各種設定を保存する
     *
     * @param array $data   各種設定のデータ
     * @return void
     */
    public function saveSetting($data)
    {
        $search_data = ['client_code' => $data['client_code']];
        // 各種設定データが無ければ追加、あれば更新する
        D_Setting::updateOrCreate($search_data, $data);
    }
}
