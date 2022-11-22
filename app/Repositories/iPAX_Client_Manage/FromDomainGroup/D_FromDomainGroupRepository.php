<?php

namespace App\Repositories\iPAX_Client_Manage\FromDomainGroup;

use App\Models\iPAX_Client_Manage\D_FromDomainGroup;

class D_FromDomainGroupRepository implements D_FromDomainGroupRepositoryInterface
{
    /**
     * 指定された顧客IDのFROMドメイングループ情報を取得する
     * @param  int                              $client_id  顧客ID
     * @return Illuminate\Support\Collection                FROMドメイングループ情報
     */
    public function getAll($client_id)
    {
        return D_FromDomainGroup::where('client_id', $client_id)->get();
    }

    /**
     * 指定されたIDのFROMドメイングループ情報を取得する
     * @param  int                                                  $client_id  顧客ID
     * @param  int                                                  $id         FROMドメイングループID
     * @return App\Models\iPAX_Client_Manage\D_FromDomainGroup                  FROMドメイングループ情報
     */
    public function getById($client_id, $id)
    {
        return D_FromDomainGroup::where('client_id', $client_id)->where('id', $id)->first();
    }

    /**
     * 指定されたIDリストのFROMドメイングループ情報を取得する
     * @param  int                                   $client_id  顧客ID
     * @param  array                                 $id_list  顧客IDリスト
     * @return Illuminate\Support\Collection         FROMドメイングループ情報
     */
    public function getByIds($client_id, $id_list)
    {
        return D_FromDomainGroup::where('client_id', $client_id)->whereIn('id', $id_list)->get();
    }

    /**
     * FROMドメイングループ情報の登録
     * @param   array   $data   登録データ
     * @return  int             登録ID
     */
    public function create($data)
    {
        return D_FromDomainGroup::create($data);
    }

    /**
     * FROMドメイングループ情報の更新
     * @param   int     $id     更新対象のID
     * @param   array   $data   更新データ
     * @return  int             更新したレコード数
     */
    public function update($id, $data)
    {
        return D_FromDomainGroup::where('id', $id)->update($data);
    }

    /**
     * FROMドメイングループ情報の削除
     * @param   int     $id     削除対象のID
     * @return  int             削除したレコード数
     */
    public function delete($id)
    {
        return D_FromDomainGroup::where('id', $id)->delete();
    }

}
