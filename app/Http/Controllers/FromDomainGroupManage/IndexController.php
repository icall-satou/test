<?php

namespace App\Http\Controllers\FromDomainGroupManage;

use App\Http\Controllers\Controller;
use App\Http\Requests\FromDomainGroupManage\RegistRequest;
use App\Http\Requests\FromDomainGroupManage\UpdateRequest;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface;
use App\Repositories\iPAX_SELECT\L_ReplaceDomainRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\FromDomainGroup\D_FromDomainGroupRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\iPAX_Client_Manage\D_ClientRole;

class IndexController extends Controller
{
    protected $M_Client_repository;
    protected $L_ReplaceDomain_repository;
    protected $D_FromDomainGroup_repository;

    public function __construct(
        M_ClientRepositoryInterface $M_Client_repository,
        L_ReplaceDomainRepositoryInterface $L_ReplaceDomain_repository,
        D_FromDomainGroupRepositoryInterface $D_FromDomainGroup_repository
    )
    {
        $this->M_Client_repository = $M_Client_repository;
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
        $client_code = $request->client_code;
        $route_name = route('from_domain_group_manage.regist', ['client_code' => $client_code]);
        $client_id = Auth::user()->client_id;

        // 他顧客の情報にアクセスしないように制御
        $this->checkInvalidAccess($client_code);

        if (!empty($id)) {
            // 編集対象のデータを取得
            $edit_target_data = $this->D_FromDomainGroup_repository->getById($client_code, $id);

            // 対象のデータが無かった場合はTOP画面へリダイレクト
            if (empty($edit_target_data)) {
                return redirect()->route('from_domain_group_manage.index', ['client_code' => $client_code]);
            }
            $group_name = $edit_target_data->group_name;
            $from_domain_list_text = $edit_target_data->from_domain_list;
            $op_name = "編集";
            $route_name = route('from_domain_group_manage.update', ['id' => $id, 'client_code' => $client_code]);
        }

        // 登録済み一覧データを取得
        $from_domain_group_list = $this->D_FromDomainGroup_repository->getAll($client_code);

        // 各顧客別権限データを取得
        $user = Auth::User();
        $client_name = $user->name;
        $client_data = D_ClientRole::where([
            ['client_name','=',$client_name],
            ['client_code','=',$client_code],
            ['product_name','=','CHECK']
        ])->first();

        return view('from_domain_group_manage.index', compact('group_name', 'from_domain_list_text', 'from_domain_group_list', 'id', 'op', 'op_name', 'route_name', 'client_code','client_data'));
    }

    /**
     * 登録処理
     */
    public function regist(RegistRequest $request)
    {
        $client_code = $request->client_code;
        // 他顧客の情報にアクセスしないように制御
        $this->checkInvalidAccess($client_code);

        $data = [
            'client_id' => Auth::user()->client_id,
            'group_name' => $request->group_name,
            'from_domain_list' => $request->from_domain_list_text,
            'client_code' => $client_code
        ];
        $this->D_FromDomainGroup_repository->create($data);
        return redirect()->route('from_domain_group_manage.index', ['client_code' => $client_code])->with('message', $request->group_name."を登録しました。");
    }

    /**
     * 更新処理
     */
    public function update(UpdateRequest $request)
    {
        $client_code = $request->client_code;
        // 他顧客の情報にアクセスしないように制御
        $this->checkInvalidAccess($client_code);

        // 更新対象のデータを取得
        $target_data = $this->D_FromDomainGroup_repository->getById($client_code, $request->id);
        // 対象のデータが無かった場合はTOP画面へリダイレクト
        if (empty($target_data)) {
            return redirect()->route('from_domain_group_manage.index', ['client_code' => $client_code]);
        }

        $data = [
            'group_name' => $request->group_name,
            'from_domain_list' => $request->from_domain_list_text,
        ];
        $this->D_FromDomainGroup_repository->update($request->id, $data);
        return redirect()->route('from_domain_group_manage.index', ['client_code' => $client_code])->with('message', $request->group_name."を編集しました。");
    }

    /**
     * 削除処理
     */
    public function delete(Request $request)
    {
        $client_code = $request->client_code;
        // 他顧客の情報にアクセスしないように制御
        $this->checkInvalidAccess($client_code);

        // 削除対象のデータを取得
        $target_data = $this->D_FromDomainGroup_repository->getById($client_code, $request->id);
        // 対象のデータが無かった場合はTOP画面へリダイレクト
        if (empty($target_data)) {
            return redirect()->route('from_domain_group_manage.index', ['client_code' => $client_code]);
        }

        $this->D_FromDomainGroup_repository->delete($request->id);
        return redirect()->route('from_domain_group_manage.index', ['client_code' => $client_code])->with('message', $target_data->group_name."を削除しました。");
    }

    /**
     * 他顧客の情報にアクセスしないように制御する処理
     *
     * @param   string $client_code 顧客コード
     * @return  void
     */
    public function checkInvalidAccess($client_code)
    {
        $client_id = Auth::user()->client_id;
        // 顧客コード取得
        $client_code_list = $this->M_Client_repository->getClientCodeList($client_id)->pluck('client_code')->toArray();

        if (!in_array($client_code, $client_code_list)) {
            // 他顧客の情報にアクセスしようとしている場合は403ページにリダイレクト
            abort(403);
        }
    }
}
