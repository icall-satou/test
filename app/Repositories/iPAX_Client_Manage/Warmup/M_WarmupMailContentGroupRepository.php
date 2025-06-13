<?php

namespace App\Repositories\iPAX_Client_Manage\Warmup;

use App\Models\iPAX_Client_Manage\M_WarmupMailContentGroup;
use App\Models\iPAX_Client_Manage\D_WarmupSetting;

/**
 * メール内容グループマスターリポジトリ
 */
class M_WarmupMailContentGroupRepository implements M_WarmupMailContentGroupRepositoryInterface
{
    /**
     * 全てのメール内容グループを取得する
     *
     * @return \Illuminate\Support\Collection
     */
    public function getAll()
    {
        return M_WarmupMailContentGroup::where('is_updated', 0)
            ->where('is_deleted', 0)
            ->get();
    }

    /**
     * 全てのメール内容グループを取得する（is_updatedやis_deletedに関わらず）
     *
     * @return \Illuminate\Support\Collection
     */
    public function getAllWithFlags()
    {
        return M_WarmupMailContentGroup::all();
    }

    /**
     * 指定IDのメール内容グループを取得する（有効なデータのみ）
     *
     * @param int $id メール内容グループID
     * @return \App\Models\iPAX_Client_Manage\M_WarmupMailContentGroup|null
     */
    public function getById($id)
    {
        return M_WarmupMailContentGroup::where('id', $id)
            ->where('is_updated', 0)
            ->where('is_deleted', 0)
            ->first();
    }

    /**
     * 指定IDのメール内容グループを取得する（無効なデータも含む）
     *
     * @param int $id メール内容グループID
     * @return \App\Models\iPAX_Client_Manage\M_WarmupMailContentGroup|null
     */
    public function getByIdAll($id)
    {
        return M_WarmupMailContentGroup::where('id', $id)
            ->first();
    }

    /**
     * 複数IDのメール内容グループを取得する（無効なデータも含む）
     * @param  array $ids メール内容グループID
     * @return Illuminate\Support\Collection メール内容グループ情報
     */
    public function getByIdsAll($ids)
    {
        return M_WarmupMailContentGroup::whereIn('id', $ids)
            ->get();
    }

    /**
     * メール内容グループを作成する
     *
     * @param array $data
     * @return \App\Models\iPAX_Client_Manage\M_WarmupMailContentGroup
     */
    public function store(array $data)
    {
        return M_WarmupMailContentGroup::create($data);
    }

    /**
     * メール内容グループを更新する
     *
     * @param int $id
     * @param array $data
     * @return int
     */
    public function update($id, array $data)
    {
        return M_WarmupMailContentGroup::where('id', $id)->update($data);
    }

    /**
     * メール内容グループを論理削除する
     *
     * @param int $id
     * @return int
     */
    public function softDelete($id)
    {
        return M_WarmupMailContentGroup::where('id', $id)->update(['is_deleted' => 1]);
    }

    /**
     * メール内容グループを物理削除する
     *
     * @param int $id
     * @return int
     */
    public function delete($id)
    {
        return M_WarmupMailContentGroup::where('id', $id)->delete();
    }

    /**
     * D_WarmupSettingでグループが使用されているか確認する
     * @param  int   $id   確認対象のグループID
     * @return bool        使用されている場合はtrue
     */
    public function isUsedInWarmupSetting($id)
    {
        return D_WarmupSetting::where('mail_content_group_id', $id)->exists();
    }

    /**
     * メール内容グループをD_WarmupSettingの使用状況に応じて更新または新規登録し返却する
     *
     * @param int   $id   更新対象のメール内容グループID
     * @param array $data 更新または登録データ
     * @return \App\Models\iPAX_Client_Manage\M_WarmupMailContentGroup|null
     */
    public function upsertByWarmupSetting($id, array $data)
    {
        // D_WarmupSettingテーブルで使用中かを確認
        $in_use = $this->isUsedInWarmupSetting($id);
        if ($in_use) {
            // 使用中なら既存グループを論理更新(is_updatedフラグ)
            M_WarmupMailContentGroup::where('id', $id)
                ->update(['is_updated' => 1]);
            // 新規登録として返却
            return $this->store($data);
        }

        // 未使用なら更新して返却
        $this->update($id, $data);
        return $this->getById($id);
    }
}
