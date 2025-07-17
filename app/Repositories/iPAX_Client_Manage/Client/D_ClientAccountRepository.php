<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

use App\Models\iPAX_Client_Manage\D_ClientAccount;

class D_ClientAccountRepository implements D_ClientAccountRepositoryInterface
{
    /**
     * 指定されたIDの権限IDを取得する
     * @param int      $id    ID
     * @return string         D_ClientAccountのrole
     */
    public static function getClientRole($id)
    {
        $query = D_ClientAccount::select('role')->where('id', '=', $id);
        return $query->first()->role;
    }

    /**
     * 指定された顧客IDのデータを取得する
     * @param int      $client_id    顧客ID
     * @return array                 D_ClientAccountのデータ
     */
    public static function getClientData($client_id)
    {
        $query = D_ClientAccount::where('client_id', '=', $client_id);
        return $query->get();
    }

    /**
     * 「顧客管理用」のデータを取得する
     * 「ClientAccount」「Client」「ClientCode」のデータを取得
     * IDを指定しない場合は全てのデータを取得
     * @param int      $id            ID
     * @return object                 D_ClientAccount
     */
    public function getClientManage($id = null)
    {
        $query = D_ClientAccount::query();

        if (isset($id)) {
            $query = $query->where('id', $id);
        }

        $query = $query->with('client.client_code')
            ->whereHas('client', function ($q) { // リレーション先のテーブルの条件を指定
                $q->whereIn('client_status', [
                    config('const.account_manage.CLIENT_STATUS_ACTIVE'), // 有効
                    config('const.account_manage.CLIENT_STATUS_TRIAL') // トライアル
                ]);
            });

        // 顧客名で昇順ソート
        return $query->get()->sortBy('client.client_name');
    }

    /**
     * 指定のアカウントを削除する
     * @param int      $id    ID
     * @return void
     */
    public function deleteClientAccount($id)
    {
        // D_ClientAccount モデルでアカウントを検索
        $account = D_ClientAccount::find($id);

        if ($account) {
            try {
                // アカウントが存在すれば削除
                $account->delete();
            } catch (\Exception $e) {
                // アカウントが見つからない場合の例外を投げる
                throw new \Exception("削除に失敗しました");
            }
        } else {
            // アカウントが見つからない場合の例外を投げる
            throw new \Exception("該当のアカウントは見つかりません");
        }
    }

    /**
     * 指定アカウントの取得
     * @param int $id
     * @return object
     */
    public function getAccount($id)
    {
        return D_ClientAccount::with('client')->find($id);
    }

    /**
     * 複数の指定アカウントの取得
     * @param array $ids アカウントIDの配列
     * @return object
     */
    public function getAccountsByIds(array $ids)
    {
        return D_ClientAccount::with('client')->whereIn('id', $ids)->get()->sortBy('client.client_name');
    }

    /**
     * アカウント更新
     * @param array $data
     * @return void
     */
    public function updateAccount($data)
    {
        $account = D_ClientAccount::find($data['id']);
        if ($account) {
            $account->update($data);
        } else {
            throw new \Exception();
        }
    }
}
