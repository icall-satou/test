<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

use App\Models\iPAX_Client_Manage\M_Client;

class M_ClientRepository implements M_ClientRepositoryInterface
{
    /**
     * 指定された顧客IDの顧客情報を取得する
     * @param  int      $client_id    顧客ID
     * @return object                 M_ClientのCollection
     */
    public function getClient($client_id)
    {
        return M_Client::find($client_id);
    }

    /**
     * 指定された顧客IDの閲覧IP情報を取得する
     * @param  int      $client_id    顧客ID
     * @return object                 D_ClientAllowIPのCollection
     */
    public function getAllowIp($client_id)
    {
        return M_Client::find($client_id)->allow_ip;
    }

    /**
     * 指定された顧客IDの管理コードを取得する
     * @param  int      $client_id    顧客ID
     * @return object                 M_ClientCodeのCollection
     */
    public function getClientCodeList($client_id)
    {
        return M_Client::where('client_id', $client_id)
            ->with(['client_code' => function ($query) {
                $query->orderBy('sort_order', 'asc')
                    ->orderBy('client_code', 'asc');
            }])
            ->first();
    }

    /**
     * 指定された顧客IDの顧客情報と管理コード情報を取得する
     * @param  int      $client_id    顧客ID
     * @return object                 M_Client, M_ClientCodeのCollection
     */
    public function getClientInfo($client_id)
    {
        return M_Client::with(['client_code' => function ($query) {
            // リレーションで取得した管理コードをソート
            $query->orderBy('sort_order', 'asc')
                ->orderBy('client_code', 'asc');
        }])->find($client_id);
    }

    /**
     * 有効な顧客データを全て取得する
     * @return object                       M_Client, D_ClientAccountのCollection
     */
    public function getClientManage()
    {
        $query = M_Client::select('M_Client.client_id as client_id', 'M_Client.client_name as client_name', 'D_ClientAccount.name as account_name', 'D_ClientAccount.email as email', 'D_ClientAccount.id as account_id');

        $query->rightJoin('D_ClientAccount', function ($join) {
            $join->on('M_Client.client_id', '=', 'D_ClientAccount.client_id');
            $join->where('M_Client.client_status', '=', 0);
        });

        // ID順でソート
        $query->orderBy('D_ClientAccount.id', 'asc');

        return $query->get();
    }

    /**
     * 指定された顧客IDと紐づく「D_ClientAccount」「D_AccountPageRole」「D_ClientPageCheck」を取得する
     * @param  int      $client_id    顧客ID
     * @return object   M_Client, D_ClientAccount, D_AccountPageRole, D_ClientPageCheckのCollection
     */
    public function getAccountPageRole($client_id)
    {
        return M_Client::where('client_id', $client_id)
            ->with(['clientAccount.accountPageRole', 'clientPageCheck'])
            ->first();
    }

    /**
     * 有効な顧客と紐づくアカウントを取得する
     * @return object   M_Client, D_ClientAccountのCollection
     */
    public function getClientAndAccount()
    {
        return M_Client::whereIn('client_status', [
            config('const.account_manage.CLIENT_STATUS_ACTIVE'), // 有効
            config('const.account_manage.CLIENT_STATUS_TRIAL') // トライアル
        ])
            ->with('clientAccount')
            ->orderBy('client_name', 'asc')
            ->get();
    }

    /**
     * OPT+/MAIL+を利用している顧客を取得する
     * トライアルでも有効であれば取得する
     * @return object   M_ClientのCollection
     */
    public function getOptMailClientList()
    {
        return M_Client::with('client_code')
            ->whereHas('client_code', function($query) {
                $query->where('use_optplus_admin', 1);
            })
            ->whereIn('client_status', [
                config('const.account_manage.CLIENT_STATUS_ACTIVE'), // 有効
                config('const.account_manage.CLIENT_STATUS_TRIAL') // トライアル
            ])
            ->get();
    }
}
