<?php

namespace App\Repositories\filter;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SendCountRepository implements SendCountRepositoryInterface
{
    const CONNECTION_BASE_NORMAL = "normal_send_count"; //接続するコレクション名ベース
    const CONNECTION_BASE_SES = "ses_send_count";
    const START_POSITION = 8;                     // MongoDBのsubstrの第一引数（開始位置）
    const STRING_COUNT = 2;                       // MongoDBのsubstrの第二引数（取得文字数）


    /**
     *  年月を指定して日別集計データを取得する
     *
     * @param   string      $search_date    集計月(年月01)
     * @param   int         $client_id      顧客ID
     * @param   string      $client_code    顧客コード
     * @param   int         $send_type      送信種別
     * @return  array       $result_array   指定した月の日別集計データ
     */
    public function getDailyCarrierCount($search_date, $client_id, $client_code, $send_type)
    {
        $result_array = [];     // 日ごとでキャリアごとの集計データ取得結果を格納する配列
        $collection_name = "";
        $month_beginning = (int)Carbon::parse($search_date)->startOfMonth()->format('Ymd');  // 月始め
        $month_end = (int)Carbon::parse($search_date)->endOfMonth()->format('Ymd');          // 月終わり
        $carrier_collection = collect(config('const.CARRIER_LIST')); // キャリア一覧のコレクション
        $include_aggregate_carrier_collection = collect(config('const.INCLUDE_AGGREGATE_CARRIER_LIST')); // 集計に加算するキャリア設定

        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;

        // 顧客ID、顧客コードに合わせてDB接続
        $mongo_db = DB::connection($db_connection_name);

        // 配信タイプによって接続するコレクションを変更する
        if ($send_type === config('const.receive_total_opt.VIP_SEND_TYPE.NORMAL')) {
            $collection_name = self::CONNECTION_BASE_NORMAL;
        } elseif ($send_type === config('const.receive_total_opt.VIP_SEND_TYPE.VIP')) {
            $collection_name = self::CONNECTION_BASE_SES;
        }

        // 日ごとの集計データを取得する
        for ($date = $month_beginning; $date <= $month_end; $date++) {
            $day = (int)substr($date, -self::STRING_COUNT);

            // 集約クエリを実行
            $cursor = $mongo_db->collection($collection_name . $date)->raw(function ($collection) {
                return $collection->aggregate([
                    ['$group' => [
                        '_id' => '$carrier',     // $carrier フィールドの値によってグループ化
                        'count' => ['$sum' => 1] // 各グループのドキュメント数をカウント
                    ]]
                ]);
            });

            // 集計結果を配列に格納
            foreach ($cursor as $object) {
                if ($object->_id !== 'other' && $carrier_collection->contains($object->_id)) {
                    // 集計を表示するキャリアの場合
                    if (!isset($result_array[$day][$object->_id])) {
                        $result_array[$day][$object->_id] = 0;
                    }
                    $result_array[$day][$object->_id] += $object->count;
                } elseif ($include_aggregate_carrier_collection->has($object->_id)) {
                    // 集計をまとめるキャリアの場合
                    $include_aggregate_carrier = $include_aggregate_carrier_collection->get($object->_id);
                    if (!isset($result_array[$day][$include_aggregate_carrier])) {
                        $result_array[$day][$include_aggregate_carrier] = 0;
                    }
                    $result_array[$day][$include_aggregate_carrier] += $object->count;
                } else {
                    // 表示しないキャリアは「other」にまとめる
                    if (!isset($result_array[$day]['other'])) {
                        $result_array[$day]['other'] = 0;
                    }
                    $result_array[$day]['other'] += $object->count;
                }
            }
        }
        return $result_array;
    }


    /**
     * 年月日を指定して時間別集計データを取得する
     *
     * @param   string      $search_date    集計月(年月)
     * @param   int         $client_id      顧客ID
     * @param   string      $client_code    顧客コード
     * @param   int         $send_type      送信種別
     * @return  array       $result_array   指定した日の集計データ
     */
    public function getHourlyCarrierCount($search_date, $client_id, $client_code, $send_type)
    {
        $result_array = [];     // 日ごとでキャリアごとの集計データ取得結果を格納する配列
        $collection_name = "";
        $carrier_collection = collect(config('const.CARRIER_LIST')); // キャリア一覧のコレクション
        $include_aggregate_carrier_collection = collect(config('const.INCLUDE_AGGREGATE_CARRIER_LIST')); // 集計に加算するキャリア設定

        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;

        // 顧客ID、顧客コードに合わせてDB接続
        $mongo_db = DB::connection($db_connection_name);

        // 配信タイプによって接続するコレクションを変更する
        if ($send_type === config('const.receive_total_opt.VIP_SEND_TYPE.NORMAL')) {
            $collection_name = self::CONNECTION_BASE_NORMAL;
        } elseif ($send_type === config('const.receive_total_opt.VIP_SEND_TYPE.VIP')) {
            $collection_name = self::CONNECTION_BASE_SES;
        }

        // 集約クエリを実行
        // 時間別にキャリア名で集計する
        $cursor = $mongo_db->collection($collection_name . $search_date)->raw(function ($collection) {
            return $collection->aggregate([
                [
                    '$group' => [
                        '_id' => [
                            'hour' => [
                                '$substr' => ['$send_count_date', self::START_POSITION, self::STRING_COUNT]  // 日付フィールドの最後の2文字を抽出
                            ],
                            'carrier' => '$carrier'
                        ],
                        'count' => ['$sum' => 1]
                    ]
                ]
            ]);
        });

        // 集計結果を配列に格納
        foreach ($cursor as $object) {
            $hour = (int)$object->_id->hour;
            if (isset($object->_id->carrier)) {
                $carrier = $object->_id->carrier;

                if ($carrier !== 'other' && $carrier_collection->contains($carrier)) {
                    // 集計を表示するキャリアの場合
                    if (!isset($result_array[$hour][$carrier])) {
                        $result_array[$hour][$carrier] = 0;
                    }
                    $result_array[$hour][$carrier] += $object->count;
                } elseif ($include_aggregate_carrier_collection->has($carrier)) {
                    // 集計をまとめるキャリアの場合
                    $include_aggregate_carrier = $include_aggregate_carrier_collection->get($carrier);
                    if (!isset($result_array[$hour][$include_aggregate_carrier])) {
                        $result_array[$hour][$include_aggregate_carrier] = 0;
                    }
                    $result_array[$hour][$include_aggregate_carrier] += $object->count;
                } else {
                    // 表示しないキャリアは「other」にまとめる
                    if (!isset($result_array[$hour]['other'])) {
                        $result_array[$hour]['other'] = 0;
                    }
                    $result_array[$hour]['other'] += $object->count;
                }
            }
        }

        return $result_array;
    }


    /**
     * 24時間分の集計データを取得する
     * @param   int         $client_id      顧客ID
     * @param   string      $client_code    顧客コード
     * @param   int         $send_type      送信種別
     * @return int         $result_total   24時間分の集計データ
     */
    public function aggregateDailyData($client_id, $client_code, $send_type)
    {
        $collection_name = "";                          // 接続するコレクション名
        $yesterday = date('YmdH', strtotime('-1 day')); // 昨日の日付
        $today = date('YmdH');                          // 今日の日付
        $result_total = 0;                              // 昨日と今日のデータの合計
        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;

        // 顧客ID、顧客コードに合わせてDB接続
        $mongo_db = DB::connection($db_connection_name);

        // 配信タイプによって接続するコレクションを変更する
        if ($send_type === config('const.receive_total_opt.VIP_SEND_TYPE.NORMAL')) {
            $collection_name = self::CONNECTION_BASE_NORMAL;
        } elseif ($send_type === config('const.receive_total_opt.VIP_SEND_TYPE.VIP')) {
            $collection_name = self::CONNECTION_BASE_SES;
        }

        // 昨日と今日のデータを集計
        $yesterday_data = $mongo_db->collection($collection_name . substr($yesterday, 0, -self::STRING_COUNT))
            ->where('send_count_date', '>=', $yesterday)
            ->count();
        $today_data = $mongo_db->collection($collection_name . substr($today, 0, -self::STRING_COUNT))
            ->where('send_count_date', '<=', $today)
            ->count();

        // 昨日と今日のデータを合計
        $result_total = $yesterday_data + $today_data;

        return $result_total;
    }

    /**
     * キャリアごとの直近24時間の送信数を取得する
     *
     * @param   int         $client_id      顧客ID
     * @param   string      $client_code    顧客コード
     * @param   int         $send_type      送信種別
     * @return  array       $result_total   キャリアごとの直近24時間の送信数
     */
    public function aggregateDailySendData($client_id, $client_code, $send_type)
    {
        $collection_name = "";
        $yesterday = Carbon::now()->subDay()->format('Ymd'); // 昨日の日付
        $today = Carbon::now()->format('Ymd');              // 今日の日付
        $carrier_collection = collect(config('const.CARRIER_LIST')); // キャリア一覧のコレクション
        $include_aggregate_carrier_collection = collect(config('const.INCLUDE_AGGREGATE_CARRIER_LIST')); // 集計に加算するキャリア設定
        $result_total = []; // キャリアごとの送信数を格納する配列

        // 各キャリアの送信数を初期化
        foreach ($carrier_collection as $carrier) {
            $result_total[$carrier] = 0;
        }
        $result_total['other'] = 0; // その他のキャリア用

        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;

        // 顧客ID、顧客コードに合わせてDB接続
        $mongo_db = DB::connection($db_connection_name);

        // 配信タイプによって接続するコレクションを変更する
        if ($send_type === config('const.receive_total_opt.VIP_SEND_TYPE.NORMAL')) {
            $collection_name = self::CONNECTION_BASE_NORMAL;
        } elseif ($send_type === config('const.receive_total_opt.VIP_SEND_TYPE.VIP')) {
            $collection_name = self::CONNECTION_BASE_SES;
        }

        // 24時間前の時刻（正確な日時）
        $one_day_ago = Carbon::now()->subDay()->format('Y-m-d H:i:s');

        // 昨日のデータを集計（24時間前以降のデータのみ）
        $yesterday_cursor = $mongo_db->collection($collection_name . $yesterday)->raw(function ($collection) use ($one_day_ago) {
            return $collection->aggregate([
                [
                    '$match' => [
                        'ins_date' => ['$gte' => $one_day_ago]
                    ]
                ],
                [
                    '$group' => [
                        '_id' => '$carrier',     // $carrier フィールドの値によってグループ化
                        'count' => ['$sum' => 1] // 各グループのドキュメント数をカウント
                    ]
                ]
            ]);
        });

        // 今日のデータを集計
        $today_cursor = $mongo_db->collection($collection_name . $today)->raw(function ($collection) {
            return $collection->aggregate([
                ['$group' => [
                    '_id' => '$carrier',     // $carrier フィールドの値によってグループ化
                    'count' => ['$sum' => 1] // 各グループのドキュメント数をカウント
                ]]
            ]);
        });

        // 昨日のデータ処理
        $result_total = $this->processAggregateData($result_total, $yesterday_cursor, $carrier_collection, $include_aggregate_carrier_collection);

        // 今日のデータ処理
        $result_total = $this->processAggregateData($result_total, $today_cursor, $carrier_collection, $include_aggregate_carrier_collection);

        return $result_total;
    }

    /**
     * 集計データを処理し、キャリアごとの集計を行う
     *
     * @param   array       $result_total                        集計結果を格納する配列
     * @param   object      $cursor                              集計データのカーソル
     * @param   Collection  $carrier_collection                  キャリア一覧のコレクション
     * @param   Collection  $include_aggregate_carrier_collection 集計に加算するキャリア設定
     * @return  array       $result_total                        更新された集計結果
     */
    private function processAggregateData($result_total, $cursor, $carrier_collection, $include_aggregate_carrier_collection)
    {
        foreach ($cursor as $object) {
            if ($object->_id !== 'other' && $carrier_collection->contains($object->_id)) {
                // 集計を表示するキャリアの場合
                $result_total[$object->_id] += $object->count;
            } elseif ($include_aggregate_carrier_collection->has($object->_id)) {
                // 集計をまとめるキャリアの場合
                $include_aggregate_carrier = $include_aggregate_carrier_collection->get($object->_id);
                $result_total[$include_aggregate_carrier] += $object->count;
            } else {
                // 表示しないキャリアは「other」にまとめる
                $result_total['other'] += $object->count;
            }
        }
        return $result_total;
    }
}
