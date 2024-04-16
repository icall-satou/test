<?php

namespace App\Repositories\filter;

use App\Libs\CommonMongoDBClass;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Aws\Ses\SesClient;

class SesStatisticsRepository implements SesStatisticsRepositoryInterface
{
    const COLLECTION_NAME = "opt_setting_aws";            // コレクション名


    /**
     *  SESの統計情報を取得する
     *
     * @param   int         $client_id      顧客ID
     * @param   string      $client_code    顧客コード
     * @param   string      $instance_name  インスタンス名
     * @return  array       $result         SESの統計情報
     */
    public function getSesStatistics($client_id, $client_code, $instance_name)
    {
        // 結果を格納する配列
        $result = [];

        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
        // 選択した顧客コードに対してopt+のMongoDBの接続設定があるか確認
        CommonMongoDBClass::checkDbConnectionSetting($db_connection_name);

        // 顧客ID、顧客コードに合わせてDB接続
        $mongo_db = DB::connection($db_connection_name);

        // インスタンス名に対応するAWSのアクセス情報を取得
        $access = $mongo_db->collection(self::COLLECTION_NAME)
            ->where('instance_name', $instance_name)->first();

        // AWSのアクセス情報を元にSesClientを生成
        if (empty($access)) {
            return $result;
        }
        $ses_client = new SesClient([
            'version' => 'latest',
            'region' => $access['region'],
            'credentials' => [
                'key' => $access['access_key_id'],
                'secret' => $access['secret_access_key']
            ],
        ]);

        // SESの統計情報を取得
        $bounce_data = $ses_client->getSendStatistics();
        // SendDataPointsを取得
        $send_data_points = $bounce_data['SendDataPoints'];
        // メタデータを取得
        $meta = $bounce_data['@metadata'];
        // ターゲットタイムゾーンに設定
        $targetTimezone = 'Asia/Tokyo';

        foreach ($send_data_points as $key => $point) {
            $date = Carbon::parse($point['Timestamp']);

            // タイムゾーンを変換
            $timestamp = $date->timezone($targetTimezone);

            // タイムスタンプを上書き
            // ※型はCarbonインスタンス
            $send_data_points[$key]['Timestamp'] = $timestamp;
        }

        // 結果を返却
        $result = [
            'SendDataPoints' => $send_data_points,
            '@metadata' => $meta
        ];

        return $result;
    }
}
