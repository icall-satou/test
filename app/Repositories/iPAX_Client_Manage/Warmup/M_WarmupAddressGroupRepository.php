<?php

namespace App\Repositories\iPAX_Client_Manage\Warmup;

use App\Models\iPAX_Client_Manage\M_WarmupAddressGroup;
use App\Models\iPAX_Client_Manage\D_WarmupSetting;

/**
 * 宛先アドレスグループマスターリポジトリ
 */
class M_WarmupAddressGroupRepository implements M_WarmupAddressGroupRepositoryInterface
{
    /**
     * 全ての宛先アドレスグループ情報を取得する（紐づく宛先アドレス含む）
     * @return Illuminate\Support\Collection 宛先アドレスグループ情報
     */
    public function getAll()
    {
        return M_WarmupAddressGroup::with('warmupAddresses')
            ->where('is_updated', 0)
            ->where('is_deleted', 0)
            ->get();
    }

    /**
     * 全ての宛先アドレスグループ情報を取得する（is_updatedやis_deletedに関わらず）
     * @return Illuminate\Support\Collection 宛先アドレスグループ情報
     */
    public function getAllWithFlags()
    {
        return M_WarmupAddressGroup::with('warmupAddresses')->get();
    }

    /**
     * 指定IDの宛先アドレスグループを取得する（有効なデータのみ）
     * @param  int $id 宛先アドレスグループID
     * @return App\Models\iPAX_Client_Manage\M_WarmupAddressGroup 宛先アドレスグループ情報
     */
    public function getById($id)
    {
        return M_WarmupAddressGroup::with('warmupAddresses')
            ->where('id', $id)
            ->where('is_updated', 0)
            ->where('is_deleted', 0)
            ->first();
    }

    /**
     * 指定IDの宛先アドレスグループを取得する（無効なデータも含む）
     * @param  int $id 宛先アドレスグループID
     * @return App\Models\iPAX_Client_Manage\M_WarmupAddressGroup 宛先アドレスグループ情報
     */
    public function getByIdAll($id)
    {
        return M_WarmupAddressGroup::with('warmupAddresses')
            ->where('id', $id)
            ->first();
    }

    /**
     * 複数IDの宛先アドレスグループを取得する（無効なデータも含む）
     * @param  array $ids 宛先アドレスグループID
     * @return Illuminate\Support\Collection 宛先アドレスグループ情報
     */
    public function getByIdsAll($ids)
    {
        return M_WarmupAddressGroup::with('warmupAddresses')
            ->whereIn('id', $ids)
            ->get();
    }

    /**
     * 宛先アドレスグループ情報の登録
     * @param   array   $data   登録データ
     * @return  int             登録ID
     */
    public function store($data)
    {
        return M_WarmupAddressGroup::create($data);
    }

    /**
     * 宛先アドレスグループ情報の更新
     * @param   int     $id     更新対象のID
     * @param   array   $data   更新データ
     * @return  int             更新したレコード数
     */
    public function update($id, $data)
    {
        return M_WarmupAddressGroup::where('id', $id)->update($data);
    }

    /**
     * 宛先アドレスグループ情報の論理削除
     * @param   int     $id     削除対象のID
     * @return  int             削除したレコード数
     */
    public function softDelete($id)
    {
        // is_deletedを1に更新し、データは残す
        return M_WarmupAddressGroup::where('id', $id)->update(['is_deleted' => 1]);
    }

    /**
     * 宛先アドレスグループ情報の物理削除
     * @param   int     $id     削除対象のID
     * @return  int             削除したレコード数
     */
    public function delete($id)
    {
        // レコードを完全に削除する
        return M_WarmupAddressGroup::where('id', $id)->delete();
    }

    /**
     * D_WarmupSettingでグループが使用されているか確認する
     * @param  int   $id   確認対象のグループID
     * @return bool        使用されている場合はtrue
     */
    public function isUsedInWarmupSetting($id)
    {
        return D_WarmupSetting::where('address_group_id', $id)->exists();
    }

    /**
     * グループ情報をD_WarmupSettingの使用状況に応じて更新または新規登録し返却する
     * @param   int     $id    更新対象のグループID
     * @param   array   $data  更新または登録データ
     * @return  \App\Models\iPAX_Client_Manage\M_WarmupAddressGroup
     */
    public function upsertByWarmupSetting($id, $data)
    {
        // D_WarmupSettingモデルで使用中かを確認
        $in_use = $this->isUsedInWarmupSetting($id);

        if ($in_use) {
            // 使用中の場合は既存グループを論理更新(is_updatedフラグを立てる)
            M_WarmupAddressGroup::where('id', $id)
                ->update(['is_updated' => 1]);
            // 新規登録として返却
            return $this->store($data);
        }

        // 未使用の場合は既存のグループを更新して返却
        $this->update($id, $data);
        return $this->getById($id);
    }
}
