<?php

namespace App\Repositories\iPAX_Client_Manage\Warmup;

/**
 * 宛先アドレスグループマスターリポジトリインターフェース
 */
interface M_WarmupAddressGroupRepositoryInterface
{
    /**
     * 全ての宛先アドレスグループ情報を取得する（紐づく宛先アドレス含む）
     * @return Illuminate\Support\Collection 宛先アドレスグループ情報
     */
    public function getAll();

    /**
     * 全ての宛先アドレスグループ情報を取得する（is_updatedやis_deletedに関わらず）
     * @return Illuminate\Support\Collection 宛先アドレスグループ情報
     */
    public function getAllWithFlags();

    /**
     * 指定されたIDの宛先アドレスグループ情報を取得する
     * @param  int $id 宛先アドレスグループID
     * @return App\Models\iPAX_Client_Manage\M_WarmupAddressGroup 宛先アドレスグループ情報
     */
    public function getById($id);

    /**
     * 指定されたIDの宛先アドレスグループを取得する（無効なデータも含む）
     * @param  int $id 宛先アドレスグループID
     * @return App\Models\iPAX_Client_Manage\M_WarmupAddressGroup 宛先アドレスグループ情報
     */
    public function getByIdAll($id);

    /**
     * 複数IDの宛先アドレスグループを取得する（無効なデータも含む）
     * @param  array $ids 宛先アドレスグループID
     * @return Illuminate\Support\Collection 宛先アドレスグループ情報
     */
    public function getByIdsAll($ids);

    /**
     * 宛先アドレスグループ情報の登録
     * @param   array   $data   登録データ
     * @return  int             登録ID
     */
    public function store($data);

    /**
     * 宛先アドレスグループ情報の更新
     * @param   int     $id     更新対象のID
     * @param   array   $data   更新データ
     * @return  int             更新したレコード数
     */
    public function update($id, $data);

    /**
     * 宛先アドレスグループ情報の論理削除
     * @param   int     $id     削除対象のID
     * @return  int             削除したレコード数
     */
    public function softDelete($id);

    /**
     * 宛先アドレスグループ情報の物理削除
     * @param   int     $id     削除対象のID
     * @return  int             削除したレコード数
     */
    public function delete($id);

    /**
     * グループ情報をD_WarmupSettingの使用状況に応じて更新または新規登録し返却する
     * @param  int   $id   更新対象のグループID
     * @param  array $data 更新または登録データ
     * @return App\Models\iPAX_Client_Manage\M_WarmupAddressGroup 宛先アドレスグループ情報
     */
    public function upsertByWarmupSetting($id, $data);

    /**
     * D_WarmupSettingでグループが使用されているか確認する
     * @param  int   $id   確認対象のグループID
     * @return bool        使用されている場合はtrue
     */
    public function isUsedInWarmupSetting($id);
}
