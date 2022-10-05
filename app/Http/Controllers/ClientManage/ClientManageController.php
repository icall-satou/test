<?php

namespace App\Http\Controllers\ClientManage;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClientManage\ClientManage;
use App\Providers\RouteServiceProvider;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface;

use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ClientManageController extends Controller
{
    protected $M_Client_repository;

    public function __construct(
        M_ClientRepositoryInterface $M_Client_repository
    )
    {
        $this->M_Client_repository = $M_Client_repository;
    }

    public function index(ClientManage $request)
    {
        //顧客管理でログインボタンを押下された場合
        if (!empty($request->account_id)) {
            Auth::loginUsingId($request->account_id);
            return redirect()->intended(RouteServiceProvider::HOME);
        } else{
            $client_manage_show_data = [];
            $cnt = 0;
            $client_manage_data = $this->M_Client_repository->getClientManage();
            foreach ($client_manage_data as $value) {
                $client_manage_show_data[$cnt]["account_id"] = $value['account_id'];
                $client_manage_show_data[$cnt]["client_id"] = $value['client_id'];
                $client_manage_show_data[$cnt]["client_name"] = $value['client_name'];
                $client_manage_show_data[$cnt]["account_name"] = $value['account_name'];
                $client_manage_show_data[$cnt]["email"] = $value['email'];
                $cnt++;
            }
            return view('client_manage.index', compact('client_manage_show_data'));
        }

    }
}
