<?php

namespace App\Repositories\filter;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SesCarrierPermanentBouncesRepository implements SesCarrierPermanentBouncesRepositoryInterface
{
    const CONNECTION_BASE = "ses_carrier_permanent_bounces";   //接続するコレクション名ベース
    const START_TIME = 0; // 0時
    const END_TIME = 23;  // 23時
    const START_DAY = 1;  // 1日

    /**
     * 年月を指定して日別バウンス数集計データを取得する
     *
     * @param   string      $search_date    集計月(年月01)
     * @param   int         $client_id      顧客ID
     * @param   string      $client_code    顧客コード
     * @return  array       $result_array   指定した月の日別バウンス数集計データ
     */
    public function getDailyBounceCount($search_date, $client_id, $client_code)
    {
        $result_array = [];     // 日ごとでキャリアごとのバウンス数集計データ
        $month_beginning = Carbon::parse($search_date)->startOfMonth();  // 月始め
        $month_end = Carbon::parse($search_date)->endOfMonth();          // 月終わり
        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;

        // 顧客ID、顧客コードに合わせてDB接続
        $mongo_db = DB::connection($db_connection_name);

        // 全月分のデータを1回のクエリで取得
        $start_date = $month_beginning->format('Y-m-d') . ' 00:00:00';
        $end_date = $month_end->format('Y-m-d') . ' 23:59:59';

        $bounce_data = $mongo_db->collection(self::CONNECTION_BASE)
            ->where('ins_date', '>=', $start_date)
            ->where('ins_date', '<=', $end_date)
            ->get();

        // 日別の初期化（1日から月末日まで）
        $days_in_month = $month_end->day;
        for ($day = self::START_DAY; $day <= $days_in_month; $day++) {
            $result_array[$day] = $this->aggregateCarrierData([]);
        }

        // 取得したデータを日別に分類
        foreach ($bounce_data as $data) {
            if (!isset($data['ins_date'])) continue;
            $day = (int)Carbon::parse($data['ins_date'])->format('d');
            $daily_data[$day][] = $data;
        }

        // 各日のデータを集計
        for ($day = self::START_DAY; $day <= $days_in_month; $day++) {
            if (!empty($daily_data[$day])) {
                $result_array[$day] = $this->aggregateCarrierData($daily_data[$day]);
            }
        }

        return $result_array;
    }

    /**
     * 年月日を指定して時間別バウンス数集計データを取得する
     *
     * @param   string      $search_date    集計日(年月日)
     * @param   int         $client_id      顧客ID
     * @param   string      $client_code    顧客コード
     * @return  array       $result         指定した日の時間別バウンス数集計データ
     */
    public function getHourlyBounceCount($search_date, $client_id, $client_code)
    {
        $result_array = [];
        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;

        // 1日分のデータを1回のクエリで取得
        $start_day = Carbon::parse($search_date)->startOfDay()->format('Y-m-d H:i:s');
        $end_day = Carbon::parse($search_date)->endOfDay()->format('Y-m-d H:i:s');

        $mongo_db = DB::connection($db_connection_name);
        $bounce_data = $mongo_db->collection(self::CONNECTION_BASE)
            ->where('ins_date', '>=', $start_day)
            ->where('ins_date', '<=', $end_day)
            ->get();

        // 時間ごとにデータを分類
        for ($hour = self::START_TIME; $hour <= self::END_TIME; $hour++) {
            $result_array[$hour] = $this->aggregateCarrierData([]);
        }

        // 取得したデータを時間別に振り分ける
        foreach ($bounce_data as $data) {
            if (!isset($data['ins_date'])) continue;
            $hour = (int)Carbon::parse($data['ins_date'])->format('H');
            $hourly_data[$hour][] = $data;
        }

        // 各時間帯のデータを集計
        for ($hour = self::START_TIME; $hour <= self::END_TIME; $hour++) {
            if (!empty($hourly_data[$hour])) {
                $result_array[$hour] = $this->aggregateCarrierData($hourly_data[$hour]);
            }
        }

        return $result_array;
    }

    /**
     * 直近24時間のバウンス数を取得する
     *
     * @param   int         $client_id      顧客ID
     * @param   string      $client_code    顧客コード
     * @return  array       $result_total   24時間分のバウンス数データ
     */
    public function aggregateDailyBounceData($client_id, $client_code)
    {
        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
        $result_total = []; // キャリアごとのバウンス数を格納する配列

        // 顧客ID、顧客コードに合わせてDB接続
        $mongo_db = DB::connection($db_connection_name);

        // 24時間前から現在までのバウンス数を取得
        $one_day_ago = Carbon::now()->subDay()->format('Y-m-d H:i:s');

        $bounce_data = $mongo_db->collection(self::CONNECTION_BASE)
            ->where('ins_date', '>=', $one_day_ago)
            ->get();

        // 結果をキャリア別に集計
        $result_total = $this->aggregateCarrierData($bounce_data->toArray());

        return $result_total;
    }

    /**
     * プラス管理画面の表示用にキャリアの集計を行う
     *
     * @param   array   $carrier_data  キャリアデータ
     * @return  array   $result_total  集計結果
     */
    private function aggregateCarrierData($carrier_data)
    {
        $carrier_collection = collect(config('const.CARRIER_LIST')); // キャリア一覧のコレクション
        $include_aggregate_carrier_collection = collect(config('const.INCLUDE_AGGREGATE_CARRIER_LIST')); // 集計に加算するキャリア設定

        // 各キャリアのバウンス数を初期化
        foreach ($carrier_collection as $carrier) {
            $result_total[$carrier] = 0;
        }
        if (empty($carrier_data) || !is_array($carrier_data)) return $result_total;

        // バウンス数を集計
        foreach ($carrier_data as $data) {
            if (!isset($data['carrier'])) continue;
            $carrier = $data['carrier'];

            if ($carrier !== 'other' && $carrier_collection->contains($carrier)) {
                // 集計を表示するキャリアの場合
                $result_total[$carrier]++;
            } elseif ($include_aggregate_carrier_collection->has($carrier)) {
                // 集計をまとめるキャリアの場合
                $include_aggregate_carrier = $include_aggregate_carrier_collection->get($carrier);
                $result_total[$include_aggregate_carrier]++;
            } else {
                // 表示しないキャリアは「other」にまとめる
                $result_total['other']++;
            }
        }

        return $result_total;
    }
}
