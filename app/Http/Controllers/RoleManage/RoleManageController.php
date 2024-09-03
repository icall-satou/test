<?php

namespace App\Http\Controllers\RoleManage;

use App\Http\Controllers\Controller;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\D_ClientRoleRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\D_ClientAccountRepositoryInterface;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Libs\CommonCheckUseProductsClass;
use Illuminate\Support\Facades\Gate;

class RoleManageController extends Controller
{
    protected $M_Client_repository;
    protected $M_ClientCode_repository;
    protected $D_ClientRole_repository;
    protected $D_ClientAccount_repository;
    public function __construct(
        M_ClientRepositoryInterface $M_Client_repository,
        M_ClientCodeRepositoryInterface $M_ClientCode_repository,
        D_ClientRoleRepositoryInterface $D_ClientRole_repository,
        D_ClientAccountRepositoryInterface $D_ClientAccount_repository
    ) {
        $this->M_Client_repository = $M_Client_repository;
        $this->M_ClientCode_repository = $M_ClientCode_repository;
        $this->D_ClientRole_repository = $D_ClientRole_repository;
        $this->D_ClientAccount_repository = $D_ClientAccount_repository;
    }

    const USE_PRODUCTS_FLAG = 1;           // 該当の商材を利用している場合のフラグ

    const NOT_ROLE = 0;                    // 権限を持っていない場合のフラグ
    const ROLE_VIEW_FLAG = 1;              // 情報表示権限を持っている場合のフラグ
    const ROLE_ADD_UPDATE_FLAG = 2;        // 追加/更新権限を持っている場合のフラグ
    const ROLE_DELETE_FLAG = 3;            // 削除権限を持っている場合のフラグ

    /**
     * アクセス時の処理
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;
        $client_manage_data = $this->D_ClientRole_repository->getBondClientData($client_id);
        $message = $request->input('result');

        // 権限を持っているかどうかをチェック
        if (Gate::allows('usage_check')) {
            $auth_check['CHECK+'] = true;
        }
        if (Gate::allows('usage_opt')) {
            $auth_check['OPT+'] = true;
        }
        if (Gate::allows('usage_cleanplus')) {
            $auth_check['CLEAN'] = true;
        }

        foreach ($client_manage_data as $role_account_data) {
            // 権限が設定されている場合はロールレベルを取得
            if (isset($auth_check['CHECK+'])) {
                $product_data['CHECK+'][$role_account_data->id] = $role_account_data->client_role_check;
            }
            if (isset($auth_check['OPT+'])) {
                $product_data['OPT+'][$role_account_data->id] = $role_account_data->client_role_opt;
            }
            if (isset($auth_check['CLEAN'])) {
                $product_data['CLEAN'][$role_account_data->id] = $role_account_data->client_role_clean;
            }
        }

        // 権限が設定されていない場合は空の配列を設定
        if (!$product_data) {
            $product_data = [];
        }

        return view('role_manage.index', compact('client_manage_data', 'request', 'message', 'product_data'));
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
     * D_ClientRoleの権限をアカウントごとに設定する
     * @param object   $request                       設定された権限
     * @param object   $client_manage_data            D_ClientAccountのデータ
     */
    public function productRoleCheck($request, $client_manage_data)
    {
        // CHECK+の権限変更
        $name = 'CHECK+' . $client_manage_data->id;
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
        $name = 'OPT+' . $client_manage_data->id;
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
        $name = 'CLEAN' . $client_manage_data->id;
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
