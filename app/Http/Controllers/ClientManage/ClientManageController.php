<?php

namespace App\Http\Controllers\ClientManage;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\ClientManage\ClientManage;
use App\Providers\RouteServiceProvider;
use App\Repositories\iPAX_Client_Manage\Client\D_ClientAccountRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class ClientManageController extends Controller
{
    protected $D_ClientAccount_repository;

    const CHECK_PLUS = 'CHECK+';
    const OPT_PLUS = 'OPT+';
    const MAIL_PLUS = 'MAIL+';
    const CLEAN = 'CLEAN';
    const CLEAN_PLUS = 'CLEAN+';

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

        // 通常の顧客リスト - DB処理用
        $client_list = [
            self::CHECK_PLUS,
            self::OPT_PLUS,
            self::CLEAN,
            self::CLEAN_PLUS,
        ];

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
            // MAIL+も初期化（OPT+/MAIL+どちらかのみ表示するための準備）
            $usage_status[$client_id][self::MAIL_PLUS] = false;

            if (!empty($client[config('const.USE_CHECKMAIL_ADMIN_COLUMN_NAME')])) {
                // CHECK+契約中の場合
                $usage_status[$client_id][self::CHECK_PLUS] = true;
            }

            // アカウントに紐づいている複数の管理コード分ループ
            if (is_array($client['client_code'])) {
                foreach ($client['client_code'] as $client_code) {
                    if (!empty($client_code[config('const.USE_OPTPLUS_COLUMN_NAME')])) {
                        // OPT+、MAIL+の契約状況を確認
                        if (!$usage_status[$client_id][self::OPT_PLUS] && !$client['change_mailplus']) {
                            // OPT+契約中（MAIL+に切り替えていない場合）
                            $usage_status[$client_id][self::OPT_PLUS] = true;
                        } else if (!$usage_status[$client_id][self::MAIL_PLUS] && $client['change_mailplus']) {
                            // MAIL+契約中（MAIL+に切り替えている場合）
                            $usage_status[$client_id][self::MAIL_PLUS] = true;
                        }
                    }

                    if (!empty($client_code[config('const.USE_CLEANPLUS_COLUMN_NAME')])) {
                        // CLEAN+契約中
                        if (!$usage_status[$client_id][self::CLEAN_PLUS] && !empty($client_code[config('const.USE_AWSCLEANING_COLUMN_NAME')])) {
                            $usage_status[$client_id][self::CLEAN_PLUS] = true;
                        } elseif (!$usage_status[$client_id][self::CLEAN] && empty($client_code[config('const.USE_AWSCLEANING_COLUMN_NAME')])) {
                            $usage_status[$client_id][self::CLEAN] = true;
                        }
                    }
                }
            }
        }

        // 表示用の商材リストを作成
        $display_client_list = [];

        foreach ($client_manage_data as $key => $value) {
            $client_manage_show_data[$key]["account_id"] = $value['id'];
            $client_manage_show_data[$key]["client_id"] = $value['client_id'];
            $client_manage_show_data[$key]["client_name"] = $value['client']['client_name'] ?? '';
            $client_manage_show_data[$key]["account_name"] = $value['name'];
            $client_manage_show_data[$key]["email"] = $value['email'];

            // アカウントごとの契約状況
            $client_manage_show_data[$key]["usage_status"][self::CHECK_PLUS]
                = $usage_status[$value['client_id']][self::CHECK_PLUS] ?? false;

            // OPT+またはMAIL+のどちらか一方のみを設定
            $client_change_mailplus = $value['client']['change_mailplus'] ?? false;
            if ($client_change_mailplus) {
                $client_manage_show_data[$key]["usage_status"][self::MAIL_PLUS]
                    = $usage_status[$value['client_id']][self::MAIL_PLUS] ?? false;
                $client_manage_show_data[$key]["usage_status"][self::OPT_PLUS] = false;
            } else {
                $client_manage_show_data[$key]["usage_status"][self::OPT_PLUS]
                    = $usage_status[$value['client_id']][self::OPT_PLUS] ?? false;
                $client_manage_show_data[$key]["usage_status"][self::MAIL_PLUS] = false;
            }

            $client_manage_show_data[$key]["usage_status"][self::CLEAN_PLUS]
                = $usage_status[$value['client_id']][self::CLEAN_PLUS] ?? false;
            $client_manage_show_data[$key]["usage_status"][self::CLEAN]
                = $usage_status[$value['client_id']][self::CLEAN] ?? false;
        }

        return view(
            'client_manage.index',
            compact(
                'client_manage_show_data'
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
            Cookie::queue(Cookie::forget(config('const.TAB_COOKIE_NAME')));
            return redirect()->intended(RouteServiceProvider::HOME); //ログイン後のリダイレクト
        }

        return redirect()->back()->withErrors(['errors' => 'ログインに失敗しました']);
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
