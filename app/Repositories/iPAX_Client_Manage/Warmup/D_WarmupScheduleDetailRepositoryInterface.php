<?php

namespace App\Repositories\iPAX_Client_Manage\Warmup;

/**
 * スケジュール詳細データリポジトリインターフェース
 */
interface D_WarmupScheduleDetailRepositoryInterface
{
    /**
     * 指定されたグループIDのスケジュール詳細情報を取得する
     * @param  int $schedule_id スケジュールグループID
     * @return Illuminate\Support\Collection スケジュール詳細情報
     */
    public function getByScheduleId($schedule_id);

    /**
     * 指定されたIDのスケジュール詳細情報を取得する
     * @param  int $id スケジュール詳細ID
     * @return App\Models\iPAX_Client_Manage\M_WarmupScheduleDetail スケジュール詳細情報
     */
    public function getById($id);

    /**
     * スケジュール詳細情報の登録
     * @param   array   $data   登録データ
     * @return  int             登録ID
     */
    public function store($data);

    /**
     * スケジュール詳細情報の更新
     * @param   int     $id     更新対象のID
     * @param   array   $data   更新データ
     * @return  int             更新したレコード数
     */
    public function update($id, $data);

    /**
     * スケジュール詳細情報の一括削除
     * @param   array   $ids     削除対象のID
     * @return  int             削除したレコード数
     */
    public function bulkDelete($ids);

    /**
     * 指定されたグループIDのスケジュール詳細情報を全て削除する
     * @param   int     $schedule_id     グループID
     * @return  int             削除したレコード数
     */
    public function deleteByScheduleId($schedule_id);
}
