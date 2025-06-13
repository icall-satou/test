<?php

namespace App\Repositories\iPAX_Client_Manage\Warmup;

use App\Models\iPAX_Client_Manage\M_WarmupScheduleGroup;
use App\Models\iPAX_Client_Manage\D_WarmupSetting;

/**
 * スケジュールグループマスターリポジトリ
 */
class M_WarmupScheduleGroupRepository implements M_WarmupScheduleGroupRepositoryInterface
{
    /**
     * 全てのスケジュールグループ情報を取得する
     * @return \Illuminate\Support\Collection
     */
    public function getAll()
    {
        return M_WarmupScheduleGroup::with(['scheduleDetails' => function ($query) {
            $query->orderBy('day', 'asc');
        }])
            ->where('is_updated', 0)
            ->where('is_deleted', 0)
            ->get();
    }

    /**
     * 全てのスケジュールグループ情報を取得する（is_updatedやis_deletedに関わらず）
     * @return \Illuminate\Support\Collection
     */
    public function getAllWithFlags()
    {
        return M_WarmupScheduleGroup::with(['scheduleDetails' => function ($query) {
            $query->orderBy('day', 'asc');
        }])->get();
    }

    /**
     * 指定されたIDのスケジュールグループ情報を取得する
     * @param int $id
     * @return M_WarmupScheduleGroup|null
     */
    public function getById($id)
    {
        return M_WarmupScheduleGroup::with(['scheduleDetails' => function ($query) {
            $query->orderBy('day', 'asc');
        }])
            ->where('id', $id)
            ->where('is_updated', 0)
            ->where('is_deleted', 0)
            ->first();
    }

    /**
     * 指定されたIDのスケジュールグループ情報を取得する（無効なデータも含む）
     * @param int $id
     * @return M_WarmupScheduleGroup|null
     */
    public function getByIdAll($id)
    {
        return M_WarmupScheduleGroup::with(['scheduleDetails' => function ($query) {
            $query->orderBy('day', 'asc');
        }])
            ->where('id', $id)
            ->first();
    }

    /**
     * 複数IDのスケジュールグループを取得する（無効なデータも含む）
     * @param  array $ids スケジュールグループID
     * @return Illuminate\Support\Collection スケジュールグループ情報
     */
    public function getByIdsAll($ids)
    {
        return M_WarmupScheduleGroup::with(['scheduleDetails' => function ($query) {
            $query->orderBy('day', 'asc');
        }])
            ->whereIn('id', $ids)
            ->get();
    }

    /**
     * スケジュールグループ情報の登録
     * @param array $data
     * @return M_WarmupScheduleGroup
     */
    public function store($data)
    {
        return M_WarmupScheduleGroup::create($data);
    }

    /**
     * スケジュールグループ情報の更新
     * @param int $id
     * @param array $data
     * @return int 更新したレコード数
     */
    public function update($id, $data)
    {
        $schedule_group = M_WarmupScheduleGroup::find($id);

        return M_WarmupScheduleGroup::where('id', $id)->update($data);
    }

    /**
     * スケジュールグループ情報の論理削除
     * @param int $id
     * @return int 削除したレコード数
     */
    public function softDelete($id)
    {
        return M_WarmupScheduleGroup::where('id', $id)
            ->update(['is_deleted' => 1]);
    }

    /**
     * スケジュールグループ情報の物理削除
     * @param int $id
     * @return int 削除したレコード数
     */
    public function delete($id)
    {
        return M_WarmupScheduleGroup::where('id', $id)->delete();
    }

    /**
     * D_WarmupSettingでグループが使用されているか確認する
     * @param  int   $id   確認対象のグループID
     * @return bool        使用されている場合はtrue
     */
    public function isUsedInWarmupSetting($id)
    {
        return D_WarmupSetting::where('schedule_group_id', $id)->exists();
    }

    /**
     * スケジュールグループをウォームアップ設定で使用されているかチェックし、
     * 使用中であれば新規登録、そうでなければ既存を更新して返す
     *
     * @param  int    $id    スケジュールグループID
     * @param  array  $data  更新または登録データ
     * @return \App\Models\iPAX_Client_Manage\M_WarmupScheduleGroup
     */
    public function upsertByWarmupSetting($id, $data)
    {
        // D_WarmupSettingモデルで使用中かを確認
        $in_use = $this->isUsedInWarmupSetting($id);

        if ($in_use) {
            // 使用中なら既存グループを論理更新(is_updatedフラグ)
            M_WarmupScheduleGroup::where('id', $id)
                ->update(['is_updated' => 1]);
            // 新規登録として返却
            return $this->store($data);
        }

        // 未使用なら更新し、モデルを取得して返却
        $this->update($id, $data);
        return $this->getById($id);
    }
}
