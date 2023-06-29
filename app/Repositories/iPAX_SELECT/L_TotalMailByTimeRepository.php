<?php

namespace App\Repositories\iPAX_SELECT;

use App\Models\iPAX_SELECT\L_TotalMailByTime;
use Carbon\Carbon;

class L_TotalMailByTimeRepository implements L_TotalMailByTimeRepositoryInterface
{
    /**
     * 日を指定して時間別集計データを取得する
     *
     * @param   string    $search_date            集計日(年月日)
     * @param   string    $client_code            顧客コード(nullの場合は全顧客のデータを取得)
     * @param   array     $from_domain_group      FROMドメイングループから取得したFROMドメインリスト
     * @param   array     $from_domain_list       ユーザーが入力したFROMドメインリスト
     * @return  array
     */
    public function getTotalMailByTime($search_date, $client_code, $from_domain_group = null, $from_domain_list = null)
    {
        $query = L_TotalMailByTime::select(
            'carrier',
            'client_id',
            'client_code',
            'total_send',
            'total_receive',
            'tally_date',
            'time_period',
            'from_domain',
            'total_receive_without_spam'
        );

        // 顧客コード
        if ($client_code) {
            $query->where('client_code', '=', $client_code);
        }
        // FROMドメイングループ
        if ($from_domain_group) {
            $query->whereIn('from_domain', $from_domain_group);
        }
        // FROMドメイン
        if ($from_domain_list) {
            $query->whereIn('from_domain', $from_domain_list);
        }

        // 集計日
        $search_date = Carbon::parse($search_date)->format('Y-m-d');
        $query->where('tally_date', '=', $search_date);
        $query->orderBy('time_period', 'asc');

        return $query->get();
    }

    /**
     * 集計日時を指定し、取得不要な顧客のデータを除外して時間別集計データを取得する
     *
     * @param   string    $search_date                  集計日(年月日 時)
     * @param   array     $exclusion_client_code_list   検索条件に含めない顧客コードのリスト
     * @return  array
     */
    public function getTotalMailByTimeConditionalExclusion($search_date, $exclusion_client_code_list)
    {
        $query = L_TotalMailByTime::select('carrier', 'client_code');
        $query->selectRaw('SUM(total_send) as total_send');
        $query->selectRaw('SUM(total_receive) as total_receive');
        $query->selectRaw('SUM(total_receive_without_spam) as total_receive_without_spam');
        $query->selectRaw('CASE WHEN SUM(total_send) < 1 OR SUM(total_receive) < 1 THEN 0.0 '
            .'ELSE CAST(ROUND((1.0*SUM(total_receive) / SUM(total_send))*100,1) as DECIMAL(4,1)) END as send_success_rate'
        );
        $query->selectRaw('CASE WHEN SUM(total_send) < 1 OR SUM(total_receive_without_spam) < 1 THEN 0.0 '
            .'ELSE CAST(ROUND((1.0*SUM(total_receive_without_spam) / SUM(total_send))*100,1) as DECIMAL(4,1)) END as send_success_rate_without_spam'
        );

        // 取得しない顧客のデータを除外して検索する
        foreach ($exclusion_client_code_list as $client_code) {
            $query->where('client_code', '<>', $client_code);
        }
        $date = Carbon::parse($search_date)->format('Y-m-d');
        $hour = Carbon::parse($search_date)->format('H');
        $query->where('tally_date', '=', $date);
        $query->where('time_period', '=', $hour);
        $query->groupBy('carrier', 'client_code');

        return $query->get();
    }

    /**
     * 集計日を指定して時間別集計データを削除する
     *
     * @param string $search_date   削除したい集計データの日
     * @param string $search_hour   削除したい集計データの時間帯
     * @return void
     */
    public function deleteTotalMailByTime($search_date, $search_hour)
    {
        $query = L_TotalMailByTime::where('tally_date', '=', $search_date);
        $query->where('time_period', '=', $search_hour);
        $query->delete();
    }
}
