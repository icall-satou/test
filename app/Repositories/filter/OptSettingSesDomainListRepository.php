<?php

namespace App\Repositories\filter;

use App\Libs\CommonMongoDBClass;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OptSettingSesDomainListRepository implements OptSettingSesDomainListRepositoryInterface
{
    const MONGO_COL_OPT_SETTING_SES_DOMAIN_LIST = "opt_setting_ses_domain_list"; //接続するコレクション名

    /**
     * 各インスタンスのドメインリストを取得する処理
     *
     * @param   string  $client_code    ：顧客コード
     * @return  object                  ：取得したドメインリスト
     */
    public function getDomainList($client_code)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
        // 選択した顧客コードに対してopt+のMongoDBの接続設定があるか確認
        CommonMongoDBClass::checkDbConnectionSetting($db_connection_name);

        // 顧客ID、顧客コードに合わせて新規DB接続
        $query = DB::connection($db_connection_name)->table(self::MONGO_COL_OPT_SETTING_SES_DOMAIN_LIST);

        // 「opt_setting_ses_domain_list」コレクションからドメインリストを取得する
        $query->select(
            'instance',
            'domain_list',
        );

        return $query->get();
    }

    /**
     * インスタンスを指定して、ドメインリストを取得する処理
     *
     * @param   string  $client_code    ：顧客コード
     * @param   string  $instance       ：インスタンス名
     * @return  object                  ：取得したドメインリスト
     */
    public function getDomainListByInstance($client_code, $instance)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
        // 選択した顧客コードに対してopt+のMongoDBの接続設定があるか確認
        CommonMongoDBClass::checkDbConnectionSetting($db_connection_name);

        // 顧客ID、顧客コードに合わせて新規DB接続
        $query = DB::connection($db_connection_name)->table(self::MONGO_COL_OPT_SETTING_SES_DOMAIN_LIST);

        // インスタンスを指定して「opt_setting_ses_domain_list」コレクションからドメインリストを取得する
        $query->select('domain_list');
        $query->where('instance', '=', $instance);

        return $query->get();
    }
}
