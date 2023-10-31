<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

use App\Models\iPAX_Client_Manage\D_ClientAllowIP;

class D_ClientAllowIPRepository implements D_ClientAllowIPRepositoryInterface
{
    /**
     * IPアドレス管理設定を取得
     *
     * @return  void
     */
    public function getSetting($client_id)
    {
        $query = D_ClientAllowIP::select(
            'id',
            'client_id',
            'ip_address',
            'comment'
        );
        $query->where('client_id', '=', $client_id);
        $query->orderBy('id', 'asc');

        return $query->get();
    }

    /**
     * 更新・削除しようとしている設定が、該当の顧客のものかどうか判定
     *
     * @param   int     $client_id      顧客ID
     * @param   int     $setting_id     設定ID
     * @return  bool                    false：正常、 true：不正
     */
    public function checkInvalid($client_id, $setting_id)
    {
        $query = D_ClientAllowIP::select(
            'id',
        );
        $query->where('client_id', '=', $client_id);
        $query->where('id', '=', $setting_id);

        if ($query->get()->count() === 0) {
            // 該当の顧客以外の設定を更新・削除しようとしている
            return true;
        } else {
            // 正常判定
            return false;
        }
    }

    /**
     * IPアドレス管理データを追加する
     *
     * @param   array   $insert_data    追加するデータ
     * @return  void
     */
    public function insertSetting($insert_data)
    {
        D_ClientAllowIP::updateOrCreate($insert_data);
    }

    /**
     * IPアドレス管理データを更新する
     *
     * @param   int     $setting_id     更新する設定ID
     * @param   array   $update_data    更新するデータ
     * @return  void
     */
    public function updateSetting($setting_id, $update_data)
    {
        $query = D_ClientAllowIP::where('id', '=', $setting_id);
        $query->update($update_data);
    }

    /**
     * IPアドレス管理データを削除する
     *
     * @param   int $setting_id
     * @return  void
     */
    public function deleteSetting($setting_id)
    {
        $query = D_ClientAllowIP::where('id', '=', $setting_id);
        $query->delete();
    }

    /**
     * 登録するIPアドレスが重複していないかどうか
     *
     * @param   int         $client_id    顧客ID
     * @param   string      $ip_address   登録しようとしているIPアドレス
     * @param   int         $setting_id   許可IPアドレス設定ID（編集時に指定）
     * @return  bool                      結果（true重複していない：, false：重複している）
     */
    public function checkDuplicateIp($client_id, $ip_address, $setting_id = 0)
    {
        $query = D_ClientAllowIP::select(
            'id'
        );

        $query->where('client_id', '=', $client_id);
        $query->where('ip_address', '=', $ip_address);
        if ($setting_id) {
            $query->where('id', '!=', $setting_id);
        }

        if ($query->get()->count() === 0) {
            return true;
        } else {
            return false;
        }
    }
}
