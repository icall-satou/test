<?php

namespace App\Http\Controllers\ReceiveOpt;

use App\Http\Controllers\Controller;
use App\Repositories\filter\SesSendCountRepositoryInterface;
use App\Repositories\filter\UsersRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OptDeleteController extends Controller
{
    protected $SesSendCount_repository;
    protected $users_repository;

    public function __construct(
        SesSendCountRepositoryInterface $SesSendCount_repository,
        UsersRepositoryInterface $users_repository
    )
    {
        $this->SesSendCount_repository = $SesSendCount_repository;
        $this->users_repository = $users_repository;
    }

    // アクセス時
    public function index(Request $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        $client_code = $request->client_code;   // 顧客コード
        $user_id = $request->user_id;           // usersコレクションのID

        // モーダルウィンドウに表示するオプトデータを取得
        $user_data_list = $this->users_repository->getOptDataByUserId($user_id, $client_code);

        return view('receive_opt.opt_delete', compact(
            'client_id',
            'user_data_list',
            'client_code',
            'user_id'
        ));
    }

    // 削除時の処理
    public function delete(Request $request)
    {
        // リクエスト値
        $client_code = $request->client_code;           // 顧客コード
        $user_id = $request->user_id;                   // usersコレクションのID

        // 削除
        $this->users_repository->deleteOptData($user_id, $client_code);

        // 表示用メッセージをセット
        session()->flash('delete_message', '対象データを削除しました。');
        return redirect()->back();
    }
}
