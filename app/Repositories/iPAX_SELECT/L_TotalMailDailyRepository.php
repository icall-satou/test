<?php

namespace App\Repositories\iPAX_SELECT;

use App\Models\iPAX_SELECT\L_TotalMailDaily;
use Carbon\Carbon;

class L_TotalMailDailyRepository implements L_TotalMailDailyRepositoryInterface
{
    /**
     *  月を指定して日別集計データを取得する
     *
     * @param string    $search_date            集計月(年月)
     * @param string    $client_code            顧客コード
     * @param array     $from_domain_group      FROMドメイングループから取得したFROMドメインリスト
     * @param array     $from_domain_list       ユーザーが入力したFROMドメインリスト
     * @return array
     */
    public function getTotalMailDaily($search_date, $client_code, $from_domain_group = null, $from_domain_list = null)
    {
        $query = L_TotalMailDaily::select(
            'carrier',
            'total_send',
            'total_receive',
            'tally_date',
            'day_period',
            'from_domain',
            'client_code',
            'total_receive_without_spam'
        );

        $query->where('client_code', '=', $client_code);

        // FROMドメイングループ
        if ($from_domain_group) {
            $query->whereIn('from_domain', $from_domain_group);
        }
        // FROMドメイン
        if ($from_domain_list) {
            $query->whereIn('from_domain', $from_domain_list);
        }

        $from_date = Carbon::parse($search_date)->startOfMonth()->format('Y-m-d');
        $to_date = Carbon::parse($search_date)->endOfMonth()->format('Y-m-d');

        $query->where('tally_date', '>=', $from_date);
        $query->where('tally_date', '<=', $to_date);
        $query->orderBy('day_period', 'asc');

        return $query->get();
    }

    /**
     *  指定した日にち～指定日までの集計データを取得する
     * ※週間集計データ取得用
     * @param string    $start_date             開始日
     * @param string    $end_date               終了日
     * @param string    $client_code            顧客コード
     * @param array     $from_domain_group      FROMドメイングループから取得したFROMドメインリスト
     * @param array     $from_domain_list       ユーザーが入力したFROMドメインリスト
     * @return array
     */
    public function getTotalMailDailyBetween($start_date, $end_date, $client_code, $from_domain_group = null, $from_domain_list = null)
    {
        $query = L_TotalMailDaily::query();

        $query->where('client_code', '=', $client_code);

        // FROMドメイングループ
        if ($from_domain_group) {
            $query->whereIn('from_domain', $from_domain_group);
        }
        // FROMドメイン
        if ($from_domain_list) {
            $query->whereIn('from_domain', $from_domain_list);
        }

        $from_date = Carbon::parse($start_date)->format('Y-m-d');
        $to_date = Carbon::parse($end_date)->format('Y-m-d');

        $query->whereBetween('tally_date', [$from_date, $to_date]);
        $query->orderBy('tally_date', 'asc');

        return $query->get();
    }

    /**
     * 集計日を指定して時間別集計データを削除する
     *
     * @param string $search_date   削除したい集計データの日
     * @return void
     */
    public function deleteTotalMailDaily($search_date)
    {
        $date = Carbon::parse($search_date)->format('Y-m-d');
        $day = Carbon::parse($search_date)->format('d');

        $query = L_TotalMailDaily::where('tally_date', '=', $date);
        $query->where('day_period', '=', $day);
        $query->delete();
    }
}
