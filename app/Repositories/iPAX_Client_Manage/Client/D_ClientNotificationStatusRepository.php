<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

use App\Models\iPAX_Client_Manage\D_ClientNotificationStatus;
use Carbon\Carbon;

class D_ClientNotificationStatusRepository implements D_ClientNotificationStatusRepositoryInterface
{
    // 通知フラグ
    const IS_CHECK_FLAG = 1;

    /**
     * OPT+からの禁止ワードチェック通知を受け取るかどうかの判定
     *
     * @param  int      $client_id  : 顧客ID
     * @return boolean              : 通知を受け取る場合はtrue、受け取らない場合はfalse
     */
    public function isOptNgWordNotification(int $client_id):bool
    {
        // 「D_ClientNotificationStatus」と「M_Client」を結合
        $query = D_ClientNotificationStatus::rightJoin('M_Client', function ($join) {
            $join->on('D_ClientNotificationStatus.client_id', '=', 'M_Client.client_id');
        });

        // 顧客IDで絞り込み
        $query->where('M_Client.client_id', $client_id);

        // 通知フラグがONである
        $query->where('M_Client.opt_ng_word_check_flag', self::IS_CHECK_FLAG);

        // 「D_ClientNotificationStatus」にレコードが存在しない（NULL）か、現在時刻が 実行日時 + 実行間隔 を超えていることを条件に追加
        $query->where(function ($subQuery) {
            // 「D_ClientNotificationStatus」にレコードが存在しない（NULL、未通知）の場合
            $subQuery->whereNull('D_ClientNotificationStatus.opt_ng_word_check_date');
            // 通知可能時刻になっている場合
            $subQuery->orWhereRaw('GETDATE() > DATEADD(DAY, M_Client.opt_ng_word_check_term_day, D_ClientNotificationStatus.opt_ng_word_check_date)');
        });

        // データが存在するかどうかを確認
        $exists = $query->exists();

        return $exists;
    }

    /**
     * 禁止ワードチェック通知を受け取った日時を更新する
     *
     * @param  int      $client_id  : 顧客ID
     * @return void
     */
    public function updateOptNgWordNotification(int $client_id):void
    {
        // 通知日時を更新（レコードが存在しない場合は新規作成）
        D_ClientNotificationStatus::updateOrCreate(
            ['client_id' => $client_id],
            ['opt_ng_word_check_date' => Carbon::now()]
        );
    }
}