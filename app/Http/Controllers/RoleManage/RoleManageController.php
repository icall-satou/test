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

class RoleManageController extends Controller
{
    protected $M_Client_repository;
    protected $M_ClientCode_repository;
    protected $D_ClientRole_repository;
    protected $D_ClientAccount_repository;
    public function __construct(M_ClientRepositoryInterface $M_Client_repository,M_ClientCodeRepositoryInterface $M_ClientCode_repository,D_ClientRoleRepositoryInterface $D_ClientRole_repository,D_ClientAccountRepositoryInterface $D_ClientAccount_repository)
    {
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

        // アカウントデータを取得
        $client_manage_name_data = [];
        $client_manage_data = $this->D_ClientAccount_repository->getClientName($client_id);
        foreach($client_manage_data as $value){
            $client_manage_name_data[] = $value->name;
        }

        //商材ごとにD_ClientRoleテーブルを取得する
        $check_role = $this->D_ClientRole_repository->getClientRole('CHECK');
        $opt_role = $this->D_ClientRole_repository->getClientRole('OPT');
        $clean_role = $this->D_ClientRole_repository->getClientRole('CLEAN');
        $other_role = $this->D_ClientRole_repository->getClientRole('OTHER');

        return view('role_manage.index', compact('client_manage_name_data','check_role','opt_role','clean_role','other_role','request'));
    }

    /**
     * 権限を更新する
     */
    public function update(Request $request){
        $user = Auth::user();
        $client_id = $user->client_id;

        // アカウントデータを取得
        $client_manage_name_data = [];
        $client_manage_data = $this->D_ClientAccount_repository->getClientName($client_id);
        foreach($client_manage_data as $value){
            $client_manage_name_data[] = $value->name;
        }

        // 各商材ごとに顧客の権限を更新する
        $this->productRoleCheck($request,$client_manage_name_data,$client_id,'CHECK');
        $this->productRoleCheck($request,$client_manage_name_data,$client_id,'OPT');
        $this->productRoleCheck($request,$client_manage_name_data,$client_id,'CLEAN');
        $this->productRoleCheck($request,$client_manage_name_data,$client_id,'OTHER');
        // 設定完了メッセージ
        $request->merge(['result' => '設定が完了しました。']);
        // index関数に飛ぶ
        return $this->index($request);
    }

    /**
     * D_ClientRoleのclient_roleを各商材ごとに設定された権限に変更する
     * @param object   $request                       設定された権限
     * @param array    $client_manage_name_data       アカウントの配列
     * @param int      $client_id                     顧客ID
     * @param string   $product                       商材名
     */
    public function productRoleCheck($request,$client_manage_name_data,$client_id,$product){
        $m_client_code = $this->M_ClientCode_repository->getClientCodeData($client_id);
        foreach($client_manage_name_data as $client){
            foreach($m_client_code as $client_data){
                // 商材名とアカウントから設定された権限を取得
                $name = $product.$client;
                $CHECK_list = $request->input($name);
                if($product == 'CHECK'){
                    $usage_status = $this->M_Client_repository->getClientUsage($client_id);
                }elseif($product == 'OPT'){
                    $usage_status = $this->M_ClientCode_repository->getClientUsage($client_data->client_code,'use_optplus_admin');
                }elseif($product == 'CLEAN'){
                    $usage_status = $this->M_ClientCode_repository->getClientUsage($client_data->client_code,'use_cleanplus_admin');
                }elseif($product == 'OTHER'){
                    $usage_status = self::USE_PRODUCTS_FLAG;
                }
                if($CHECK_list && ($usage_status == self::USE_PRODUCTS_FLAG)){
                    if($CHECK_list == '削除'){
                        // 削除権限に設定する
                        \DB::table('D_ClientRole')->where([
                            ['client_name','=',$client],
                            ['client_code','=',$client_data->client_code],
                            ['product_name','=',$product]
                        ])->update([
                            'client_role' => self::ROLE_DELETE_FLAG
                        ]);
                    }elseif($CHECK_list == '追加/更新'){
                        // 追加/更新権限に設定する
                        \DB::table('D_ClientRole')->where([
                            ['client_name','=',$client],
                            ['client_code','=',$client_data->client_code],
                            ['product_name','=',$product]
                        ])->update([
                            'client_role' => self::ROLE_ADD_UPDATE_FLAG
                        ]);
                    }elseif($CHECK_list == '情報表示'){
                        // 情報表示権限に設定する
                        \DB::table('D_ClientRole')->where([
                            ['client_name','=',$client],
                            ['client_code','=',$client_data->client_code],
                            ['product_name','=',$product]
                        ])->update([
                            'client_role' => self::ROLE_VIEW_FLAG
                        ]);
                    }
                }elseif(!$CHECK_list){
                    // 権限なしに設定する
                    \DB::table('D_ClientRole')->where([
                        ['client_name','=',$client],
                        ['client_code','=',$client_data->client_code],
                        ['product_name','=',$product]
                    ])->update([
                        'client_role' => self::NOT_ROLE
                    ]);
                }
            }
        }
    }
}