<?php

namespace App\Http\Controllers\AccountManage;

use App\Http\Controllers\Controller;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\D_ClientAccountRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Requests\AccountManage\AccountStoreRequest;
use App\Http\Requests\AccountManage\AccountUpdateRequest;
use App\Http\Requests\AccountManage\AccountDeleteRequest;
use App\Models\iPAX_Client_Manage\D_ClientAccount;
use App\Models\iPAX_Client_Manage\D_ClientRole;
use Illuminate\Support\Facades\DB;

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
        // 稼働している全ての顧客と紐づくアカウントを取得
        $client_and_account = $this->M_Client_repository->getClientAndAccount();
        $client_list = $client_and_account->pluck('client_name', 'client_id');
        $client_account_list = $client_and_account->pluck('clientAccount', 'client_id');

        // 全顧客一覧用のデータを先頭に追加
        $client_list->prepend(config('const.account_manage.ALL_CLIENT_NAME'), config('const.account_manage.ALL_CLIENT_ID'));
        $client_account_list->prepend($client_account_list->flatten(), config('const.account_manage.ALL_CLIENT_ID'));

        // アカウントデータ整形(モデルのhidden設定によりパスワードが消えるため)
        foreach ($client_account_list as $client_id => $account_list) {
            $client_account_list[$client_id] = $account_list->map(function ($account) {
                return [
                    'id' => $account->id,
                    'client_id' => $account->client_id,
                    'name' => $account->name,
                    'email' => $account->email,
                    'password' => $account->password,
                    'role' => $account->role,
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
        // バリデーション済みのデータのみ配列として取得
        // バリデーションを掛けているデータは全てアカウントのカラムデータなので、そのまま登録処理に渡す
        $account_data = $request->validated();

        $default_role = config('const.DEFAULT_ROLE'); // デフォルトのロール
        $client_id = $account_data['client_id'] ?? config('const.account_manage.ALL_CLIENT_ID');

        try {
            DB::beginTransaction();

            // アカウント登録
            $createdAccount = D_ClientAccount::create($account_data);

            // ロール登録
            D_ClientRole::insert([
                'client_account_id' => $createdAccount->id,
                'client_role_check' => $default_role,
                'client_role_opt' => $default_role,
                'client_role_clean' => $default_role,
                'client_role_other' => $default_role,
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('account_manage.index')
                ->withErrors(['errors' => '登録に失敗しました。'])
                ->with(['client_id' => $client_id]);
        }

        return redirect()->route('account_manage.index')->with(
            [
                'message' => '登録に成功しました。',
                'client_id' => $client_id
            ]
        );
    }

    /**
     * アカウント編集モーダル表示
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function modalUpdate(Request $request)
    {
        $account_data = $this->D_ClientAccount_repository->getAccount($request->account_id);
        $select_client_id = $request->select_client_id;

        return view('account_manage.modal_update', compact('account_data', 'select_client_id'));
    }

    /**
     * アカウント更新
     * 非同期でエラーがあるかチェックしており、
     * エラーがない場合、直接submitを行いajaxは通らない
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
            'role' => $request->modal_role,
            'memo' => $request->modal_memo,
        ];

        try {
            $this->D_ClientAccount_repository->updateAccount($account_data);
            $client_id = $request->select_client_id;
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => '更新に失敗しました。'], 422);
            }
            return redirect()->back()->withErrors(['errors' => '更新に失敗しました。']);
        }

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => '更新に成功しました。']);
        }

        return redirect()->route('account_manage.index')->with(
            [
                'message' => '更新に成功しました。',
                'client_id' => $client_id
            ]
        );
    }

    /**
     * アカウント削除用モーダル表示
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function modalDelete(Request $request)
    {
        $account_data = $this->D_ClientAccount_repository->getAccount($request->account_id);
        $select_client_id = $request->select_client_id;

        return view('account_manage.modal_delete', compact('account_data', 'select_client_id'));
    }

    /**
     * アカウント削除
     * @param AccountDeleteRequest $request
     * @return \Illuminate\View\View
     */
    public function delete(AccountDeleteRequest $request)
    {
        $client_id = config('const.account_manage.ALL_CLIENT_ID');

        try {
            $client_id = $request->select_client_id;
            $this->D_ClientAccount_repository->deleteClientAccount($request->account_id);

            return redirect()->route('account_manage.index')->with(
                [
                    'message' => '削除しました',
                    'client_id' => $client_id
                ]
            );
        } catch (\Exception $e) {
            return redirect()->route('account_manage.index')
                ->withErrors(['errors' => '削除に失敗しました'])
                ->with(['client_id' => $client_id]);
        }
    }
}
