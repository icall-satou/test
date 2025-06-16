<?php

namespace App\Repositories\iPAX_Client_Manage\Warmup;

/**
 * スケジュールグループマスターリポジトリインターフェース
 */
interface M_WarmupScheduleGroupRepositoryInterface
{
    /**
     * 全てのスケジュールグループ情報を取得する
     * @return \Illuminate\Support\Collection
     */
    public function getAll();

    /**
     * 全てのスケジュールグループ情報を取得する（is_updatedやis_deletedに関わらず）
     * @return \Illuminate\Support\Collection
     */
    public function getAllWithFlags();

    /**
     * 指定されたIDのスケジュールグループ情報を取得する
     * @param int $id
     * @return \App\Models\iPAX_Client_Manage\M_WarmupScheduleGroup
     */
    public function getById($id);

    /**
     * 指定されたIDのスケジュールグループ情報を取得する（無効なデータも含む）
     * @param int $id
     * @return \App\Models\iPAX_Client_Manage\M_WarmupScheduleGroup
     */
    public function getByIdAll($id);

    /**
     * 指定されたIDのスケジュールグループ情報を取得する（無効なデータも含む）
     * @param array $ids
     * @return Illuminate\Support\Collection スケジュールグループ情報
     */
    public function getByIdsAll($ids);

    /**
     * スケジュールグループ情報の登録
     * @param array $data
     * @return \App\Models\iPAX_Client_Manage\M_WarmupScheduleGroup
     */
    public function store($data);

    /**
     * スケジュールグループ情報の更新
     * @param int $id
     * @param array $data
     * @return int 更新したレコード数
     */
    public function update($id, $data);

    /**
     * スケジュールグループ情報の論理削除
     * @param int $id
     * @return int 削除したレコード数
     */
    public function softDelete($id);

    /**
     * スケジュールグループ情報の物理削除
     * @param int $id
     * @return int 削除したレコード数
     */
    public function delete($id);

    /**
     * スケジュールグループをウォームアップ設定で使用されているかチェックし、
     * 使用中であれば新規登録、そうでなければ既存を更新して返す
     *
     * @param  int    $id    スケジュールグループID
     * @param  array  $data  更新または登録データ
     * @return \App\Models\iPAX_Client_Manage\M_WarmupScheduleGroup
     */
    public function upsertByWarmupSetting($id, $data);

    /**
     * D_WarmupSettingでグループが使用されているか確認する
     * @param  int   $id   確認対象のグループID
     * @return bool        使用されている場合はtrue
     */
    public function isUsedInWarmupSetting($id);
}
