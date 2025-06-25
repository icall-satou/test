<?php

namespace App\Repositories\iPAX_DBReference;

use App\Models\iPAX_DBReference\M_ClientCode;
use Illuminate\Support\Facades\Auth;

class DBReference_M_ClientCodeRepository implements DBReference_M_ClientCodeRepositoryInterface
{
    /**
     * 指定された管理コードのデータを取得する
     *
     * @param  string $client_code  : 管理コード
     * @return object
     */
    public function getClientCodeData($client_code)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        $query = M_ClientCode::select('use_claim_list');
        $query->where('client_id', '=', $client_id);
        $query->where('client_code', '=', $client_code);

        return $query->first();
    }
}
