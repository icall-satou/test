<?php

namespace App\Http\Controllers\AccountManage;

use App\Http\Controllers\Controller;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\D_ClientAccountRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Requests\AccountManage\AccountStoreRequest;
use App\Http\Requests\AccountManage\AccountUpdateRequest;

class AccountManageController extends Controller
{
    protected $M_Client_repository;
    protected $D_ClientAccount_repository;

    public function __construct(
        M_ClientRepositoryInterface $M_Client_repository,
        D_ClientAccountRepositoryInterface $D_ClientAccount_repository,
    ) {
        $this->M_Client_repository = $M_Client_repository;
        $this->D_ClientAccount_repository = $D_ClientAccount_repository;
    }

    /**
     * アカウント管理画面
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // 全ての顧客と紐づくアカウントを取得
        $client_and_account = $this->M_Client_repository->getClientAndAccount();
        $client_list = $client_and_account->pluck('client_name', 'client_id');
        $client_account_list = $client_and_account->pluck('clientAccount', 'client_id');

        // アカウントデータ整形(モデルのhidden設定によりパスワードが消えるため)
        foreach ($client_account_list as $client_id => $account_list) {
            $client_account_list[$client_id] = $account_list->map(function ($account) {
                return [
                    'id' => $account->id,
                    'name' => $account->name,
                    'email' => $account->email,
                    'password' => $account->password,
                    'memo' => nl2br(e($account->memo)), // 改行を<br>に変換 & HTMLエスケープ
                ];
            });
        }

        // 選択状態復元のため
        $client_id = session('client_id', null);

        return view('account_manage.index', compact(
            'client_list',
            'client_account_list',
            'client_id'
        ));
    }

    /**
     * アカウント登録
     * @param AccountStoreRequest $request
     * @return \Illuminate\View\View
     */
    public function store(AccountStoreRequest $request)
    {
        try {
            // バリデーション済みのデータのみ配列として取得
            // バリデーションを掛けているデータは全てアカウントのカラムデータなので、そのまま登録処理に渡す
            $account_data = $request->validated();

            $this->D_ClientAccount_repository->createAccount($account_data);
        } catch (\Exception $e) {
            return redirect()->back()->withError(['errors' => '登録に失敗しました。']);
        }

        return redirect()->route('account_manage.index')->with([
            'message' => '登録に成功しました。',
            'client_id' => $account_data['client_id']
        ]);
    }

    /**
     * アカウント編集モーダル表示
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function modalUpdate(Request $request)
    {
        $account_data = $this->D_ClientAccount_repository->getAccount($request->account_id);

        return view('account_manage.modal_update', compact('account_data'));
    }

    /**
     * アカウント更新
     * @param AccountUpdateRequest $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function update(AccountUpdateRequest $request)
    {
        // 更新用のデータ整形
        $account_data = [
            'id' => $request->modal_id,
            'client_id' => $request->modal_client_id,
            'name' => $request->modal_name,
            'email' => $request->modal_email,
            'password' => $request->modal_password,
            'memo' => $request->modal_memo,
        ];

        try {
            $this->D_ClientAccount_repository->updateAccount($account_data);
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => '更新に失敗しました。'], 422);
            }
            return redirect()->back()->withError(['errors' => '更新に失敗しました。']);
        }

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => '更新に成功しました。']);
        }

        return redirect()->route('account_manage.index')->with([
            'message' => '更新に成功しました。',
            'client_id' => $account_data['client_id']
        ]);
    }
}
