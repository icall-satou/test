<?php

namespace App\Http\Controllers\FromDomainGroupManage;

use App\Http\Controllers\Controller;
use App\Http\Requests\FromDomainGroupManage\RegistRequest;
use App\Repositories\iPAX_SELECT\L_ReplaceDomainRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\D_SettingRepositoryInterface;
use App\Libs\CommonStringClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class IndexController extends Controller
{
    protected $L_ReplaceDomain_repository;
    protected $D_Setting_repository;
    protected $D_SettingMail_repository;

    public function __construct(
        L_ReplaceDomainRepositoryInterface $L_ReplaceDomain_repository,
        D_SettingRepositoryInterface $D_Setting_repository
    )
    {
        $this->L_ReplaceDomain_repository = $L_ReplaceDomain_repository;
        $this->D_Setting_repository = $D_Setting_repository;
    }

    /**
     * TOP画面（登録・編集画面を兼ねる）
     *
     * @return void
     */
    public function index(Request $request)
    {
        $group_name = "";
        $from_domain_list = "";
        $op_name = "登録";
        if ($request->op == "edit") {
            // 編集対象のデータを取得

            // 対象のデータが無かった場合はTOP画面へリダイレクト
            if (false) {
                redirect();
            }
            $group_name = "test";
            $from_domain_list = "from";
            $op_name = "編集";
        }
        return view('from_domain_group_manage.index', compact('group_name', 'from_domain_list', 'op_name'));
    }
}
