<?php

namespace App\Repositories\iPAX_Client_Manage\Warmup;

use App\Models\iPAX_Client_Manage\D_WarmupScheduleDetail;

/**
 * スケジュール詳細データリポジトリ
 */
class D_WarmupScheduleDetailRepository implements D_WarmupScheduleDetailRepositoryInterface
{
    /**
     * 指定されたスケジュールIDのスケジュール詳細情報を取得する
     * @param  int $schedule_id スケジュールID
     * @return Illuminate\Support\Collection スケジュール詳細情報
     */
    public function getByScheduleId($schedule_id)
    {
        return D_WarmupScheduleDetail::where('schedule_group_id', $schedule_id)
            ->orderBy('day', 'asc')
            ->get();
    }

    /**
     * 指定されたIDのスケジュール詳細情報を取得する
     * @param  int $id スケジュール詳細ID
     * @return App\Models\iPAX_Client_Manage\D_WarmupScheduleDetail スケジュール詳細情報
     */
    public function getById($id)
    {
        return D_WarmupScheduleDetail::where('id', $id)->first();
    }

    /**
     * スケジュール詳細情報の登録
     * @param   array   $data   登録データ
     * @return  int             登録ID
     */
    public function store($data)
    {
        return D_WarmupScheduleDetail::create($data);
    }

    /**
     * スケジュール詳細情報の更新
     * @param   int     $id     更新対象のID
     * @param   array   $data   更新データ
     * @return  int             更新したレコード数
     */
    public function update($id, $data)
    {
        return D_WarmupScheduleDetail::where('id', $id)->update($data);
    }

    /**
     * スケジュール詳細情報の一括削除
     * @param   array   $ids     削除対象のID
     * @return  int             削除したレコード数
     */
    public function bulkDelete($ids)
    {
        return D_WarmupScheduleDetail::whereIn('id', $ids)->delete();
    }

    /**
     * 指定されたスケジュールIDのスケジュール詳細情報を全て削除する
     * @param   int     $schedule_id     スケジュールID
     * @return  int             削除したレコード数
     */
    public function deleteByScheduleId($schedule_id)
    {
        return D_WarmupScheduleDetail::where('schedule_group_id', $schedule_id)->delete();
    }
}
