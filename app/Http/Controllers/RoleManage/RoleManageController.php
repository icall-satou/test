<?php

namespace App\Http\Controllers\RoleManage;

use App\Http\Controllers\Controller;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\D_ClientRoleRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\D_ClientAccountRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\D_ClientPageCheckRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\D_AccountPageRoleRepositoryInterface;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Http\Requests\RoleManage\PageSettingUpdateRequest;

class RoleManageController extends Controller
{
    protected $M_Client_repository;
    protected $M_ClientCode_repository;
    protected $D_ClientRole_repository;
    protected $D_ClientAccount_repository;
    protected $D_ClientPageCheck_repository;
    protected $D_AccountPageRole_repository;

    public function __construct(
        M_ClientRepositoryInterface $M_Client_repository,
        M_ClientCodeRepositoryInterface $M_ClientCode_repository,
        D_ClientRoleRepositoryInterface $D_ClientRole_repository,
        D_ClientAccountRepositoryInterface $D_ClientAccount_repository,
        D_ClientPageCheckRepositoryInterface $D_ClientPageCheck_repository,
        D_AccountPageRoleRepositoryInterface $D_AccountPageRole_repository
    ) {
        $this->M_Client_repository = $M_Client_repository;
        $this->M_ClientCode_repository = $M_ClientCode_repository;
        $this->D_ClientRole_repository = $D_ClientRole_repository;
        $this->D_ClientAccount_repository = $D_ClientAccount_repository;
        $this->D_ClientPageCheck_repository = $D_ClientPageCheck_repository;
        $this->D_AccountPageRole_repository = $D_AccountPageRole_repository;
    }

    const USE_PRODUCTS_FLAG = 1;           // 該当の商材を利用している場合のフラグ

    const NOT_ROLE = 0;                    // 権限を持っていない場合のフラグ
    const ROLE_VIEW_FLAG = 1;              // 情報表示権限を持っている場合のフラグ
    const ROLE_ADD_UPDATE_FLAG = 2;        // 追加/更新権限を持っている場合のフラグ
    const ROLE_DELETE_FLAG = 3;            // 削除権限を持っている場合のフラグ
    const ALL_PRODUCTS_STR = '全商材';      // 全商材の文字列
    const ALL_PRODUCTS_ID = 'all';          // 全商材のID

    /**
     * アクセス時の処理
     */
    public function index(Request $request)
    {
        $client_id = Auth::user()->client_id;
        $client_manage_data = $this->D_ClientRole_repository->getBondClientData($client_id);
        $message = $request->input('result');
        $product_page_data[self::ALL_PRODUCTS_ID] = self::ALL_PRODUCTS_STR; // 商材プルダウンデータ

        $check_plus_str = config('const.CLIENT_LIST')[config('const.CHECK+')]; //CHECK+
        $opt_plus_str = config('const.CLIENT_LIST')[config('const.OPT+')]; //OPT+
        $clean_str = config('const.CLIENT_LIST')[config('const.CLEAN')]; //CLEAN
        $clean_plus_str = config('const.CLIENT_LIST')[config('const.CLEAN+')]; //CLEAN+

        // 権限を持っているかどうかをチェック
        if (Gate::allows('usage_check')) {
            $auth_check[$check_plus_str] = true;
            //$product_page_data[config('const.CHECK+')] = $this->check_plus_str;
        }
        if (Gate::allows('usage_opt')) {
            $auth_check[$opt_plus_str] = true;
            $product_page_data[config('const.OPT+')] = $opt_plus_str;
        }
        if (Gate::allows('usage_cleanplus')) {
            $auth_check[$clean_str] = true;
            //$product_page_data[config('const.CLEAN')] = $this->clean_str;
        }

        foreach ($client_manage_data as $role_account_data) {
            // 権限が設定されている場合はロールレベルを取得
            if (isset($auth_check[$check_plus_str])) {
                $product_data[$check_plus_str][$role_account_data->id] = $role_account_data->client_role_check;
            }
            if (isset($auth_check[$opt_plus_str])) {
                $product_data[$opt_plus_str][$role_account_data->id] = $role_account_data->client_role_opt;
            }
            if (isset($auth_check[$clean_str])) {
                $product_data[$clean_str][$role_account_data->id] = $role_account_data->client_role_clean;
            }
        }

        // 権限が設定されていない場合は空の配列を設定
        if (!$product_data) {
            $product_data = [];
            $product_page_data = [];
        }

        return view('role_manage.index', compact(
            'client_manage_data',
            'request',
            'message',
            'product_data',
            'product_page_data'
        ));
    }

    /**
     * 権限を更新する
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        // アカウントデータを取得
        $client_manage_data = $this->D_ClientAccount_repository->getClientData($client_id);
        foreach ($client_manage_data as $value) {
            $this->productRoleCheck($request, $value);
        }

        // 設定完了メッセージ
        $request->merge(['result' => '設定が完了しました。']);

        // index関数に飛ぶ
        return $this->index($request);
    }

    /**
     * ページ別設定画面表示
     */
    public function pageSetting(Request $request)
    {
        $client_id = Auth::user()->client_id;
        $product_id = $request->input('product_page', self::ALL_PRODUCTS_ID); // 商材ID
        $product_page_data[self::ALL_PRODUCTS_ID] = self::ALL_PRODUCTS_STR; // 商材プルダウンデータ
        $check_flag = false; // 契約チェック

        $check_plus_str = config('const.CLIENT_LIST')[config('const.CHECK+')]; //CHECK+
        $opt_plus_str = config('const.CLIENT_LIST')[config('const.OPT+')]; //OPT+
        $clean_str = config('const.CLIENT_LIST')[config('const.CLEAN')]; //CLEAN
        $clean_plus_str = config('const.CLIENT_LIST')[config('const.CLEAN+')]; //CLEAN+

        // 全商材の場合は全商材indexにリダイレクト
        if ($product_id === self::ALL_PRODUCTS_ID) {
            return redirect()->route('role_manage.index');
        }

        // // 契約しているかチェック
        // if (Gate::allows('usage_check')) {
        //     // 商材プルダウン追加
        //     $product_page_data[config('const.CHECK+')] = $check_plus_str;

        //     if ($product_id === (string)config('const.CHECK+')) {
        //         // 送信されてきた商材IDが契約しているかチェック
        //         $check_flag = true;
        //     }
        // }
        if (Gate::allows('usage_opt')) {
            // 商材プルダウン追加
            $product_page_data[config('const.OPT+')] = $opt_plus_str;

            if ($product_id === (string)config('const.OPT+')) {
                // 送信されてきた商材IDが契約しているかチェック
                $check_flag = true;
            }
        }
        // if (Gate::allows('usage_cleanplus')) {
        //     // 商材プルダウン追加
        //     $product_page_data[config('const.CLEAN')] = $clean_str;

        //     if ($product_id === (string)config('const.CLEAN')) {
        //         // 送信されてきた商材IDが契約しているかチェック
        //         $check_flag = true;
        //     }
        // }

        // 契約していない商材だった場合403エラー表示
        if (!$check_flag) {
            abort(403);
        }

        $page_list = config('const.PAGE_LIST')[config('const.CLIENT_LIST')[$product_id]] ?? []; // 商材に応じたページリスト
        $role_list = config('const.ROLE_TYPE_LIST')[config('const.CLIENT_LIST')[$product_id]] ?? []; // 商材に応じたロールリスト

        // ページ名やrole_typeが定義されていない場合は403エラーを返す
        if (empty($page_list) || empty($role_list)) {
            abort(403);
        }

        // ページデータを取得
        $page_data = [];
        $page_data = $this->M_Client_repository->getAccountPageRole($client_id);

        // 顧客ごとのページロール利用フラグを取得
        $page_role_check = false;
        if ($page_data->clientPageCheck->isNotEmpty()) {
            $client_page_check = $page_data->clientPageCheck->first();
            $page_role_check_column = config('const.CLIENT_PAGE_CHECK_FLAG_COLUMN_LIST')[$product_id];
            $page_role_check = $client_page_check->$page_role_check_column ?? false;
        }

        // 表示するデータを整形
        $result_page_data = [];

        // アカウントデータを取得
        $account_data = $this->D_ClientAccount_repository->getClientData($client_id);

        // ページデータを整形
        foreach ($page_list as $page_key => $page_name) {
            $result_page_data[$page_key] = [
                'page_name' => $page_name,
                'role_list' => [],
            ];

            // ロールデータを整形
            foreach ($role_list[$page_key] as $role_key => $role_type) {
                $result_page_data[$page_key]['role_list'][$role_key] = [
                    'role_type' => $role_type,
                    'account_list' => [],
                ];

                // アカウントデータを整形
                foreach ($page_data->clientAccount as $account) {
                    // ページロールデータを取得
                    $page_role_obj = $account->accountPageRole
                        ->where('page_name', $page_key)
                        ->where('role_type', $role_key)
                        ->first();

                    $role_flag = $page_role_obj ? $page_role_obj->role_flag : 0;

                    // ページロールデータを整形
                    $result_page_data[$page_key]['role_list'][$role_key]['account_list'][$account->id] = [
                        'role_flag' => $role_flag,
                    ];
                }
            }
        }

        return view('role_manage.page_setting', compact(
            'product_id',
            'product_page_data',
            'page_role_check',
            'account_data',
            'result_page_data'
        ));
    }

    /**
     * ページ別設定更新
     */
    public function pageSettingUpdate(PageSettingUpdateRequest $request)
    {
        $client_id = Auth::user()->client_id;
        $product_id = $request->input('product_id');
        $page_role_check = $request->input('page_role_check', 0);

        // 契約しているかチェック
        $product_auth_list = [
            //config('const.CHECK+', '') => 'usage_check',
            config('const.OPT+', '') => 'usage_opt',
            //config('const.CLEAN', '') => 'usage_cleanplus',
        ];

        $product_id_int = (int)$product_id;
        $auth_key = $product_auth_list[$product_id_int] ?? null;

        if (!$auth_key || !Gate::allows($auth_key)) {
            // 契約していない商材だった場合は403エラー
            abort(403);
        }

        $page_list = config('const.PAGE_LIST')[config('const.CLIENT_LIST')[$product_id]] ?? []; // 商材に応じたページリスト
        $role_list = config('const.ROLE_TYPE_LIST')[config('const.CLIENT_LIST')[$product_id]] ?? []; // 商材に応じたロールリスト

        // ページ名やrole_typeが定義されていない場合は403エラーを返す
        if (empty($page_list) || empty($role_list)) {
            abort(403);
        }

        // アカウントデータを取得
        $account_data = $this->D_ClientAccount_repository->getClientData($client_id);

        // トランザクション開始
        \DB::beginTransaction();

        try {
            // D_ClientPageCheckの更新または作成
            $this->D_ClientPageCheck_repository->updateOrCreate($client_id, [
                config('const.CLIENT_PAGE_CHECK_FLAG_COLUMN_LIST')[$product_id] => $page_role_check
            ]);

            // D_AccountPageRoleの更新または作成
            $role_flags = $request->input('role_flags', []);

            foreach ($page_list as $page_key => $page_name) {
                foreach ($role_list[$page_key] as $role_key => $role_type) {
                    foreach ($account_data as $account) {
                        $flag = $role_flags[$page_key][$role_key][$account->id] ?? 0;
                        $this->D_AccountPageRole_repository->updateOrCreate(
                            $account->id,
                            $page_key,
                            $role_key,
                            [
                                'client_account_id' => $account->id,
                                'product_id' => $product_id,
                                'page_name' => $page_key,
                                'role_type' => $role_key,
                                'role_flag' => $flag
                            ]
                        );
                    }
                }
            }
            // コミット
            \DB::commit();

            // pageSetting関数にリダイレクト
            return redirect()->route('role_manage.page_setting', ['product_page' => $product_id])->with('message', '設定が完了しました。');
        } catch (\Exception $e) {
            // ロールバック
            \DB::rollBack();
            // エラーメッセージを返す
            return redirect()->back()->withErrors(['errors' => '設定に失敗しました。']);
        }
    }


    /**
     * D_ClientRoleの権限をアカウントごとに設定する
     * @param object   $request                       設定された権限
     * @param object   $client_manage_data            D_ClientAccountのデータ
     */
    public function productRoleCheck($request, $client_manage_data)
    {
        // CHECK+の権限変更
        $name = config('const.CLIENT_LIST')[config('const.CHECK+')] . $client_manage_data->id;
        $CHECK_list = $request->input($name);
        if ($CHECK_list) {
            // 権限が設定されている場合
            if ($CHECK_list == '削除') {
                $client_role_check = self::ROLE_DELETE_FLAG;
            } elseif ($CHECK_list == '追加/更新') {
                $client_role_check = self::ROLE_ADD_UPDATE_FLAG;
            } elseif ($CHECK_list == '情報表示') {
                $client_role_check = self::ROLE_VIEW_FLAG;
            }
        } else {
            // 無ければ権限なしにする
            $client_role_check = self::NOT_ROLE;
        }
        $name = config('const.CLIENT_LIST')[config('const.OPT+')] . $client_manage_data->id;
        $CHECK_list = $request->input($name);
        if ($CHECK_list) {
            // 権限が設定されている場合
            if ($CHECK_list == '削除') {
                $client_role_opt = self::ROLE_DELETE_FLAG;
            } elseif ($CHECK_list == '追加/更新') {
                $client_role_opt = self::ROLE_ADD_UPDATE_FLAG;
            } elseif ($CHECK_list == '情報表示') {
                $client_role_opt = self::ROLE_VIEW_FLAG;
            }
        } else {
            // 無ければ権限なしにする
            $client_role_opt = self::NOT_ROLE;
        }
        $name = config('const.CLIENT_LIST')[config('const.CLEAN')] . $client_manage_data->id;
        $CHECK_list = $request->input($name);
        if ($CHECK_list) {
            // 権限が設定されている場合
            if ($CHECK_list == '削除') {
                $client_role_clean = self::ROLE_DELETE_FLAG;
            } elseif ($CHECK_list == '追加/更新') {
                $client_role_clean = self::ROLE_ADD_UPDATE_FLAG;
            } elseif ($CHECK_list == '情報表示') {
                $client_role_clean = self::ROLE_VIEW_FLAG;
            }
        } else {
            // 無ければ権限なしにする
            $client_role_clean = self::NOT_ROLE;
        }
        $name = 'OTHER' . $client_manage_data->id;
        $CHECK_list = $request->input($name);
        if ($CHECK_list) {
            // 権限が設定されている場合
            if ($CHECK_list == '削除') {
                $client_role_other = self::ROLE_DELETE_FLAG;
            } elseif ($CHECK_list == '追加/更新') {
                $client_role_other = self::ROLE_ADD_UPDATE_FLAG;
            } elseif ($CHECK_list == '情報表示') {
                $client_role_other = self::ROLE_VIEW_FLAG;
            }
        } else {
            // 無ければ権限なしにする
            $client_role_other = self::NOT_ROLE;
        }

        // 設定された権限をテーブルに反映させる
        $table = new \App\Models\iPAX_Client_Manage\D_ClientRole();
        $table->where(
            'client_account_id',
            '=',
            $client_manage_data->id
        )->update([
            'client_role_check' => $client_role_check,
            'client_role_opt' => $client_role_opt,
            'client_role_clean' => $client_role_clean,
            'client_role_other' => $client_role_other,
        ]);
        //upd_dateを更新する
        $table->update();
    }
}
