<?php

namespace App\Http\Controllers\ClientManage;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\ClientManage\ClientManage;
use App\Providers\RouteServiceProvider;
use App\Repositories\iPAX_Client_Manage\Client\D_ClientAccountRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class ClientManageController extends Controller
{
    protected $D_ClientAccount_repository;

    public function __construct(
        D_ClientAccountRepositoryInterface $D_ClientAccount_repository,
    ) {
        $this->D_ClientAccount_repository = $D_ClientAccount_repository;
    }

    /**
     * 顧客管理画面
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $client_manage_show_data = [];

        $client_manage_data = $this->D_ClientAccount_repository->getClientManage();
        $client_manage_array = $client_manage_data->toArray();

        $clients = array_column($client_manage_array, 'client');
        $usage_status = [];

        $client_list = config('const.CLIENT_LIST'); // 顧客リスト

        // アカウントごとの契約状況
        foreach ($clients as $client) {
            if (!is_array($client)) {
                continue;
            }

            $client_id = $client['client_id'];
            // 初期化

            foreach ($client_list as $client_name) {
                $usage_status[$client_id][$client_name] = false;
            }

            if (!empty($client[config('const.USE_CHECKMAIL_ADMIN_COLUMN_NAME')])) {
                // CHECK+契約中の場合
                $usage_status[$client_id][$client_list[config('const.CHECK+')]] = true;
            }

            // アカウントに紐づいている複数の管理コード分ループ
            if (is_array($client['client_code'])) {
                foreach ($client['client_code'] as $client_code) {
                    if (!$usage_status[$client_id][$client_list[config('const.OPT+')]] && !empty($client_code[config('const.USE_OPTPLUS_COLUMN_NAME')])) {
                        // OPT+契約中
                        $usage_status[$client_id][$client_list[config('const.OPT+')]] = true;
                    }
                    if (!empty($client_code[config('const.USE_CLEANPLUS_COLUMN_NAME')])) {
                        // CLEAN+契約中
                        if (!$usage_status[$client_id][$client_list[config('const.CLEAN+')]] && !empty($client_code[config('const.USE_AWSCLEANING_COLUMN_NAME')])) {
                            $usage_status[$client_id][$client_list[config('const.CLEAN+')]] = true;
                        } elseif (!$usage_status[$client_id][$client_list[config('const.CLEAN')]] && empty($client_code[config('const.USE_AWSCLEANING_COLUMN_NAME')])) {
                            $usage_status[$client_id][$client_list[config('const.CLEAN')]] = true;
                        }
                    }
                }
            }
        }

        foreach ($client_manage_data as $key => $value) {
            $client_manage_show_data[$key]["account_id"] = $value['id'];
            $client_manage_show_data[$key]["client_id"] = $value['client_id'];
            $client_manage_show_data[$key]["client_name"] = $value['client']['client_name'] ?? '';
            $client_manage_show_data[$key]["account_name"] = $value['name'];
            $client_manage_show_data[$key]["email"] = $value['email'];
            // アカウントごとの契約状況
            $client_manage_show_data[$key]["usage_status"][$client_list[config('const.CHECK+')]]
                = $usage_status[$value['client_id']][$client_list[config('const.CHECK+')]] ?? false;
            $client_manage_show_data[$key]["usage_status"][$client_list[config('const.OPT+')]]
                = $usage_status[$value['client_id']][$client_list[config('const.OPT+')]] ?? false;
            $client_manage_show_data[$key]["usage_status"][$client_list[config('const.CLEAN+')]]
                = $usage_status[$value['client_id']][$client_list[config('const.CLEAN+')]] ?? false;
            $client_manage_show_data[$key]["usage_status"][$client_list[config('const.CLEAN')]]
                = $usage_status[$value['client_id']][$client_list[config('const.CLEAN')]] ?? false;
        }

        return view(
            'client_manage.index',
            compact(
                'client_manage_show_data',
                'client_list'
            )
        );
    }

    /**
     * 指定のアカウントでログイン
     * @param ClientManage $request
     * @return \Illuminate\View\View
     */
    public function login(ClientManage $request)
    {
        if (isset($request->account_id)) {
            //顧客管理でログインボタンを押下された場合
            Auth::loginUsingId($request->account_id);                //ログインさせる
            return redirect()->intended(RouteServiceProvider::HOME); //ログイン後のリダイレクト
        }

        return redirect()->back()->withErrors(['errors' => 'ログインに失敗しました']);
    }

    /**
     * アカウント削除用モーダル表示
     * @param ClientManage $request
     * @return \Illuminate\View\View
     */
    public function modalDelete(ClientManage $request)
    {
        $account_data = $this->D_ClientAccount_repository->getClientManage($request->account_id)->first();

        return view('client_manage.modal_delete', compact('account_data'));
    }

    /**
     * アカウント削除
     * @param ClientManage $request
     * @return \Illuminate\View\View
     */
    public function delete(ClientManage $request)
    {
        try {
            $this->D_ClientAccount_repository->deleteClientAccount($request->account_id);
            return redirect()->back()->with(['message' => '削除しました']);
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['errors' => '削除に失敗しました']);
        }
    }

    /**
     * 指定のアカウントでログインした後「IPアドレス管理」画面に遷移
     * @param ClientManage $request
     * @return \Illuminate\View\View
     */
    public function IPlogin(ClientManage $request)
    {
        if (isset($request->account_id)) {
            //顧客管理でログインボタンを押下された場合
            Auth::loginUsingId($request->account_id);                //ログインさせる
            return redirect()->route('ip_address_management.index'); //ログイン後のリダイレクト
        }

        return redirect()->back()->withErrors(['errors' => 'ログインに失敗しました']);
    }

    /**
     * 指定のアカウントでログインした後「閲覧設定」画面に遷移
     * @param ClientManage $request
     * @return \Illuminate\View\View
     */
    public function viewSettingLogin(ClientManage $request)
    {
        if (isset($request->account_id)) {
            //顧客管理でログインボタンを押下された場合
            Auth::loginUsingId($request->account_id);       //ログインさせる
            return redirect()->route('view_setting.index'); //ログイン後のリダイレクト
        }

        return redirect()->back()->withErrors(['errors' => 'ログインに失敗しました']);
    }
}
