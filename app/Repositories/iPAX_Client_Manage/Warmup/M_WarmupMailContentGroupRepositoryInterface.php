<?php

namespace App\Repositories\iPAX_Client_Manage\Warmup;

/**
 * メール内容グループリポジトリインターフェース
 */
interface M_WarmupMailContentGroupRepositoryInterface
{
    /**
     * 全てのメール内容グループを取得する
     *
     * @return \Illuminate\Support\Collection
     */
    public function getAll();

    /**
     * 全てのメール内容グループを取得する（is_updatedやis_deletedに関わらず）
     *
     * @return \Illuminate\Support\Collection
     */
    public function getAllWithFlags();

    /**
     * 指定IDのメール内容グループを取得する
     *
     * @param int $id
     * @return \App\Models\iPAX_Client_Manage\M_WarmupMailContentGroup|null
     */
    public function getById($id);

    /**
     * 指定IDのメール内容グループを取得する（無効なデータも含む）
     *
     * @param int $id
     * @return \App\Models\iPAX_Client_Manage\M_WarmupMailContentGroup|null
     */
    public function getByIdAll($id);

    /**
     * 複数IDのメール内容グループを取得する（無効なデータも含む）
     * @param  array $ids メール内容グループID
     * @return Illuminate\Support\Collection メール内容グループ情報
     */
    public function getByIdsAll($ids);

    /**
     * メール内容グループを作成する
     *
     * @param array $data
     * @return \App\Models\iPAX_Client_Manage\M_WarmupMailContentGroup
     */
    public function store(array $data);

    /**
     * メール内容グループを更新する
     *
     * @param int $id
     * @param array $data
     * @return int
     */
    public function update($id, array $data);

    /**
     * メール内容グループを論理削除する
     *
     * @param int $id
     * @return int
     */
    public function softDelete($id);

    /**
     * メール内容グループを物理削除する
     *
     * @param int $id
     * @return int
     */
    public function delete($id);

    /**
     * メール内容グループをD_WarmupSettingの使用状況に応じて更新または新規登録し返却する
     *
     * @param int   $id   更新対象のメール内容グループID
     * @param array $data 更新または登録データ
     * @return \App\Models\iPAX_Client_Manage\M_WarmupMailContentGroup|null
     */
    public function upsertByWarmupSetting($id, array $data);

    /**
     * D_WarmupSettingでグループが使用されているか確認する
     * @param  int   $id   確認対象のグループID
     * @return bool        使用されている場合はtrue
     */
    public function isUsedInWarmupSetting($id);
}
