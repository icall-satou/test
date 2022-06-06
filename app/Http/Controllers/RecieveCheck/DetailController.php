<?php

namespace App\Http\Controllers\RecieveCheck;

use App\Http\Controllers\Controller;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface;
use App\Repositories\iPAX_SELECT\L_ReplaceDomainRepositoryInterface;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DetailController extends Controller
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

        $log_id = $request->log_id;

        // 顧客コード取得
        $client_code_list = $this->M_Client_repository->getClientCodeList($client_id)->pluck('client_code')->toArray();
        // ログIDのメール詳細情報を取得
        $mail_log = $log_id;

        return view('recieve_check.detail', compact('mail_log'));
    }

}
