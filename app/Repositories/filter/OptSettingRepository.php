<?php

namespace App\Repositories\filter;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class OptSettingRepository implements OptSettingRepositoryInterface
{
    /**
     * 該当顧客のオプト設定を取得する
     *
     * @param   string $client_code     オプト設定を取得する顧客コード
     * @return  object
     */
    public function getOptSetting($client_code)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        $db_connection_name = config('database.filter').$client_id.".".$client_code;
        // 選択した顧客コードに対してopt+のMongoDBの接続設定があるか確認
        $this->checkDbConnectionSetting($db_connection_name);

        // 顧客ID、顧客コードに合わせて新規DB接続
        $query = DB::connection($db_connection_name)->table('opt_setting');

        // OPT設定を取得する
        $query->select('opt_out_method');
        return $query->first();
    }

    /**
     * 該当顧客のオプト設定を更新する
     *
     * @param   string $client_code     オプト設定を更新する顧客コード
     * @return  void
     */
    public function updateOptSetting($client_code, $update_data)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        $db_connection_name = config('database.filter').$client_id.".".$client_code;
        // 選択した顧客コードに対してopt+のMongoDBの接続設定があるか確認
        $this->checkDbConnectionSetting($db_connection_name);

        // 顧客ID、顧客コードに合わせて新規DB接続
        $query = DB::connection($db_connection_name)->table('opt_setting');

        // データ更新
        $query->update($update_data);
    }

    /**
     * DBの接続チェック処理
     *
     * @param   string $db_connection_name  接続するDB接続設定
     * @return  void
     */
    public function checkDbConnectionSetting($db_connection_name)
    {
        // 選択した顧客コードに対してopt+のMongoDBの接続設定があるか確認
        if (empty(config('database.connections.'.$db_connection_name))) {
            // 接続設定が無い場合はエラー画面にリダイレクト
            abort(403);
        }
    }
}
