<?php

namespace App\Http\Controllers\AccountInfo;

use App\Http\Controllers\Controller;
use App\Repositories\iPAX_Client_Manage\Client\D_ClientAccountRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\D_ClientAccountAddMailAddressRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\AccountInfo\AccountInfoUpdateRequest;

/**
 * アカウント情報画面コントローラー
 */
class AccountInfoController extends Controller
{
    protected $D_ClientAccount_repository;
    protected $D_ClientAccountAddMailAddress_repository;

    /**
     * コンストラクタ
     *
     * @param D_ClientAccountRepositoryInterface $D_ClientAccount_repository
     * @param D_ClientAccountAddMailAddressRepositoryInterface $D_ClientAccountAddMailAddress_repository
     */
    public function __construct(
        D_ClientAccountRepositoryInterface $D_ClientAccount_repository,
        D_ClientAccountAddMailAddressRepositoryInterface $D_ClientAccountAddMailAddress_repository
    ) {
        $this->D_ClientAccount_repository = $D_ClientAccount_repository;
        $this->D_ClientAccountAddMailAddress_repository = $D_ClientAccountAddMailAddress_repository;
    }

    /**
     * アカウント情報画面表示
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request, $account_id = null)
    {
        // 変数の初期化
        $user = Auth::user();

        // 管理者は任意のアカウントIDを参照可能、それ以外は自分自身のみ
        $selected_account_id = $account_id ?? $user->id;

        // 管理者権限チェック（roleが1の場合が管理者）
        $is_admin = ($user->role == config('const.ROLE_LIST.ROLE_ADMIN'));

        // 権限が無い場合は403
        if (!$is_admin && $selected_account_id != $user->id) {
            abort(403);
        }

        $account_id = $selected_account_id;

        // アカウント詳細情報を取得
        $account_data = $this->D_ClientAccount_repository->getAccount($selected_account_id);

        // アカウントが存在しない、または別顧客の場合は403
        if (!$account_data || $account_data->client_id !== $user->client_id) {
            abort(403);
        }

        try {
            // 追加通知先アドレス一覧を取得
            $additional_mail_addresses = $this->D_ClientAccountAddMailAddress_repository->getAddMailAddressByAccountId($selected_account_id);
            $additional_mail_addresses_array = $additional_mail_addresses->pluck('mail_address')->toArray();

            // 管理者権限がある場合、同じ顧客の全アカウント一覧を取得
            $admin_users = collect();
            $general_users = collect();

            if ($is_admin) {
                $client_accounts = $this->D_ClientAccount_repository->getClientData($user->client_id);

                // 権限別にユーザーを分類
                foreach ($client_accounts as $account) {
                    if ($account->role == config('const.ROLE_LIST.ROLE_ADMIN')) {
                        $admin_users->push($account);
                    } elseif ($account->role == config('const.ROLE_LIST.ROLE_USER')) {
                        $general_users->push($account);
                    }
                }
            }

            return view('account_info.index', compact(
                'account_data',
                'additional_mail_addresses_array',
                'is_admin',
                'admin_users',
                'general_users',
                'account_id'
            ));
        } catch (\Exception $e) {
            // エラー時でも必要な変数を初期化して渡す
            $admin_users = collect();
            $general_users = collect();
            $is_admin = false;
            $account_data = (object) ['name' => '', 'email' => '', 'password' => '', 'role' => 0];
            $additional_mail_addresses_array = [''];

            return view('account_info.index', compact(
                'account_data',
                'additional_mail_addresses_array',
                'is_admin',
                'admin_users',
                'general_users',
                'account_id'
            ))->withErrors(['error' => 'データの取得に失敗しました。']);
        }
    }

    /**
     * アカウント情報更新
     *
     * @param AccountUpdateRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(AccountInfoUpdateRequest $request)
    {
        try {
            DB::beginTransaction();

            $user = Auth::user();

            // 管理者は他アカウントを更新可能
            $is_admin = ($user->role == config('const.ROLE_LIST.ROLE_ADMIN'));
            $account_id = $request->input('account_id', $user->id);

            if (!$is_admin && $account_id != $user->id) {
                abort(403);
            }

            // アカウント情報を更新
            $account_data = [
                'id' => $account_id,
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password,
            ];

            // アップデート対象アカウントが同一顧客であるかチェック
            $targetAccount = $this->D_ClientAccount_repository->getAccount($account_id);
            if (!$targetAccount || $targetAccount->client_id !== $user->client_id) {
                abort(403);
            }

            $this->D_ClientAccount_repository->updateAccount($account_data);

            // 追加通知先アドレスを更新
            $additional_mail_addresses = $request->additional_mail_addresses ?? [];
            $this->D_ClientAccountAddMailAddress_repository->saveAddMailAddresses($account_id, $additional_mail_addresses);

            DB::commit();

            return redirect()->route('account_info.index', ['account_id' => $account_id])->with('message', '更新に成功しました。');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => '更新に失敗しました。']);
        }
    }
}
