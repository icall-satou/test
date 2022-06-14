<?php

namespace App\Http\Controllers\ReceiveCheck;

use App\Http\Controllers\Controller;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface;
use App\Repositories\iPAX_SELECT\L_ReplaceDomainRepositoryInterface;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class IndexController extends Controller
{
    protected $M_Client_repository;
    protected $L_ReplaceDomain_repository;

    public function __construct(
        M_ClientRepositoryInterface $M_Client_repository,
        L_ReplaceDomainRepositoryInterface $L_ReplaceDomain_repository
    )
    {
        $this->M_Client_repository = $M_Client_repository;
        $this->L_ReplaceDomain_repository = $L_ReplaceDomain_repository;
    }

    public function index(Request $request) {
        $user = Auth::user();
        $client_id = $user->client_id;

        // 顧客コード取得
        $client_code_list = $this->M_Client_repository->getClientCodeList($client_id)->pluck('client_code')->toArray();
        // 受信時刻の新しい順に着弾メールデータを取得
        $limit_date = new Carbon((config('const.receive_check.GET_LIST_LIMIT_DATE')*-1). ' day');
        $mail_log_list = $this->L_ReplaceDomain_repository->getLatestDataByClientCodeList($client_code_list, config('const.receive_check.GET_LIST_LIMIT_CNT'), $limit_date)->toArray();

        return view('receive_check.index', compact('mail_log_list'));
    }

}
