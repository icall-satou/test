<?php

namespace App\Repositories\filter;

use App\Libs\CommonMongoDBClass;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OptSettingSesDomainRepository implements OptSettingSesDomainRepositoryInterface
{
    const MONGO_COL_OPT_SETTING_SES_DOMAIN = "opt_setting_ses_domain"; //接続するコレクション名

    /**
     * インスタンスを指定して、ドメインリストを取得する処理
     *
     * @param   string  $client_code    ：顧客コード
     * @return  object                  ：取得したドメインリスト
     */
    public function getDomain($client_code)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
        // 選択した顧客コードに対してopt+のMongoDBの接続設定があるか確認
        CommonMongoDBClass::checkDbConnectionSetting($db_connection_name);

        // 顧客ID、顧客コードに合わせて新規DB接続
        $query = DB::connection($db_connection_name)->table(self::MONGO_COL_OPT_SETTING_SES_DOMAIN);

        // 「opt_setting_ses_domain」コレクションからドメインリストを取得する
        $query->select(
            'instance',
            'carrier',
            'domain',
            'ins_date'
        );

        $query->orderBy('instance', 'asc');

        return $query->get();
    }

    /**
     * 指定インスタンスのドメイン情報を更新する処理
     *
     * @param string    $client_code        :顧客コード
     * @param string    $instance           :インスタンス名（postfix-1など）
     * @param array     $update_domain      :更新対象のドメイン情報
     * @return void
     */
    public function updateDomain($client_code, $instance, $update_domain)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
        // 選択した顧客コードに対してopt+のMongoDBの接続設定があるか確認
        CommonMongoDBClass::checkDbConnectionSetting($db_connection_name);

        foreach ($update_domain as $carrier => $domain) {
            // 顧客ID、顧客コードに合わせて新規DB接続
            $query = DB::connection($db_connection_name)->table(self::MONGO_COL_OPT_SETTING_SES_DOMAIN);

            $query->where('instance', "=", $instance);
            if (isset(config('const.OPT_SETTING_SES_DOMAIN_UPDATE')[$carrier])) {
                // 他キャリアも同様の内容で更新する場合
                $query->whereIn('carrier', config('const.OPT_SETTING_SES_DOMAIN_UPDATE')[$carrier]);
            } else {
                // それ以外
                $query->where('carrier', "=", $carrier);
            }
            $query->update([
                "domain" => $domain
                , "upd_date" => Carbon::now()->format('Y-m-d H:m:s')
            ]);
        }
    }
}
