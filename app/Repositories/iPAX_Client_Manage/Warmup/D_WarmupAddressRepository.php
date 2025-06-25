<?php

namespace App\Repositories\iPAX_Client_Manage\Warmup;

use App\Models\iPAX_Client_Manage\D_WarmupAddress;

/**
 * 宛先アドレスデータリポジトリ
 */
class D_WarmupAddressRepository implements D_WarmupAddressRepositoryInterface
{
    /**
     * 指定されたグループIDの宛先アドレス情報を取得する
     * @param  int $address_group_id 宛先アドレスグループID
     * @return Illuminate\Support\Collection 宛先アドレス情報
     */
    public function getByGroupId($address_group_id)
    {
        return D_WarmupAddress::where('address_group_id', $address_group_id)->get();
    }

    /**
     * 指定されたIDの宛先アドレス情報を取得する
     * @param  int $id 宛先アドレスID
     * @return App\Models\iPAX_Client_Manage\D_WarmupAddress 宛先アドレス情報
     */
    public function getById($id)
    {
        return D_WarmupAddress::where('id', $id)->first();
    }

    /**
     * 宛先アドレス情報の登録
     * @param   array   $data   登録データ
     * @return  int             登録ID
     */
    public function store($data)
    {
        return D_WarmupAddress::create($data);
    }

    /**
     * 宛先アドレス情報の更新
     * @param   int     $id     更新対象のID
     * @param   array   $data   更新データ
     * @return  int             更新したレコード数
     */
    public function update($id, $data)
    {
        return D_WarmupAddress::where('id', $id)->update($data);
    }

    /**
     * 宛先アドレス情報の削除
     * @param   int     $id     削除対象のID
     * @return  int             削除したレコード数
     */
    public function delete($id)
    {
        return D_WarmupAddress::where('id', $id)->delete();
    }

    /**
     * 指定されたグループIDの宛先アドレス情報を全て削除する
     * @param   int     $address_group_id     グループID
     * @return  int             削除したレコード数
     */
    public function deleteByGroupId($address_group_id)
    {
        return D_WarmupAddress::where('address_group_id', $address_group_id)->delete();
    }

    /**
     * 宛先アドレスを複数IDで一括削除
     * @param   array   $ids   削除対象の宛先アドレスIDリスト
     * @return  int            削除件数
     */
    public function bulkDelete(array $ids)
    {
        return D_WarmupAddress::whereIn('id', $ids)->delete();
    }

    /**
     * 宛先アドレスを複数レコード一括登録
     * @param   array   $records 登録データ配列
     * @return  int             登録件数
     */
    public function bulkInsert(array $records)
    {
        // insert returns boolean, so count records inserted
        D_WarmupAddress::insert($records);
        return count($records);
    }
}
