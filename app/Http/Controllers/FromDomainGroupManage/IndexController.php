<?php

namespace App\Http\Controllers\FromDomainGroupManage;

use App\Http\Controllers\Controller;
use App\Http\Requests\FromDomainGroupManage\RegistRequest;
use App\Http\Requests\FromDomainGroupManage\UpdateRequest;
use App\Repositories\iPAX_SELECT\L_ReplaceDomainRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\FromDomainGroup\D_FromDomainGroupRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IndexController extends Controller
{
    protected $L_ReplaceDomain_repository;
    protected $D_FromDomainGroup_repository;

    public function __construct(
        L_ReplaceDomainRepositoryInterface $L_ReplaceDomain_repository,
        D_FromDomainGroupRepositoryInterface $D_FromDomainGroup_repository
    )
    {
        $this->L_ReplaceDomain_repository = $L_ReplaceDomain_repository;
        $this->D_FromDomainGroup_repository = $D_FromDomainGroup_repository;
    }

    /**
     * TOP画面（登録画面を兼ねる）
     *
     * @return void
     */
    public function index(Request $request)
    {
        $group_name = "";
        $from_domain_list_text = "";
        $id = $request->id;
        $op = $request->op;
        $op_name = "登録";
        $route_name = route('from_domain_group_manage.regist');
        $client_id = Auth::user()->client_id;

        if (!empty($id)) {
            // 編集対象のデータを取得
            $edit_target_data = $this->D_FromDomainGroup_repository->getById($client_id, $id);

            // 対象のデータが無かった場合はTOP画面へリダイレクト
            if (empty($edit_target_data)) {
                return redirect()->route('from_domain_group_manage.index');
            }
            $group_name = $edit_target_data->group_name;
            $from_domain_list_text = $edit_target_data->from_domain_list;
            $op_name = "編集";
            $route_name = route('from_domain_group_manage.update',['id' => $id]);
        }

        // 登録済み一覧データを取得
        $from_domain_group_list = $this->D_FromDomainGroup_repository->getAll($client_id);

        return view('from_domain_group_manage.index', compact('group_name', 'from_domain_list_text', 'from_domain_group_list', 'id', 'op', 'op_name', 'route_name'));
    }

    /**
     * 登録処理
     */
    public function regist(RegistRequest $request)
    {
        $data = [
            'client_id' => Auth::user()->client_id,
            'group_name' => $request->group_name,
            'from_domain_list' => $request->from_domain_list_text,
        ];
        $this->D_FromDomainGroup_repository->create($data);
        return redirect()->route('from_domain_group_manage.index')->with('message', $request->group_name."を登録しました。");;
    }

    /**
     * 更新処理
     */
    public function update(UpdateRequest $request)
    {
        $client_id = Auth::user()->client_id;

        // 更新対象のデータを取得
        $target_data = $this->D_FromDomainGroup_repository->getById($client_id, $request->id);
        // 対象のデータが無かった場合はTOP画面へリダイレクト
        if (empty($target_data)) {
            return redirect()->route('from_domain_group_manage.index');
        }

        $data = [
            'group_name' => $request->group_name,
            'from_domain_list' => $request->from_domain_list_text,
        ];
        $this->D_FromDomainGroup_repository->update($request->id, $data);
        return redirect()->route('from_domain_group_manage.index')->with('message', $request->group_name."を編集しました。");
    }

    /**
     * 削除処理
     */
    public function delete(Request $request)
    {
        $client_id = Auth::user()->client_id;

        // 削除対象のデータを取得
        $target_data = $this->D_FromDomainGroup_repository->getById($client_id, $request->id);
        // 対象のデータが無かった場合はTOP画面へリダイレクト
        if (empty($target_data)) {
            return redirect()->route('from_domain_group_manage.index');
        }

        $this->D_FromDomainGroup_repository->delete($request->id);
        return redirect()->route('from_domain_group_manage.index')->with('message', $target_data->group_name."を削除しました。");
    }

}
