<?php
// 2024/9/12 現在このファイルは使用されていません

namespace App\Http\Controllers\ReceiveOpt;

use App\Http\Controllers\Controller;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;
use App\Repositories\filter\SesSendCountRepositoryInterface;
use App\Repositories\filter\UsersRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OptStatusController extends Controller
{
    protected $M_ClientCode_repository;
    protected $SesSendCount_repository;
    protected $users_repository;
    private $nowDate;

    public function __construct(
        M_ClientCodeRepositoryInterface $M_ClientCode_repository,
        SesSendCountRepositoryInterface $SesSendCount_repository,
        UsersRepositoryInterface $users_repository
    )
    {
        $this->M_ClientCode_repository = $M_ClientCode_repository;
        $this->SesSendCount_repository = $SesSendCount_repository;
        $this->users_repository = $users_repository;

        $this->nowDate = Carbon::now()->format('Y-m-d H:i:s');
    }

    // アクセス時、更新後の処理
    public function index(Request $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        $client_code = $request->client_code;   // 顧客コード
        $user_id = $request->user_id;           // usersコレクションのID

        // モーダルウィンドウに表示する指定データを取得
        $user_data_list = $this->users_repository->getOptDataByUserId($user_id, $client_code);

        // オプトステータスのプルダウンの値を設定
        $mail_address = $user_data_list["mail_address"];
        $from_domain = $user_data_list["from_domain"];
        $send_type = $this->SesSendCount_repository->getSendType($client_id, $client_code, $mail_address, $from_domain);

        if ($send_type === config("const.OPT_MAIL_SEND_TYPE.VIP")) {
            // OPT+サーバ側が「直配信」の場合、選択肢は「イン、アウト」のみ。
            $opt_status_list = config(("const.receive_opt.OPT_STATUS_LIST_VIP_SEND"));
        } else {
            // OPT+サーバ側が「OPT+配信」の場合、選択肢は「イン、アウト、初期」
            $opt_status_list = config(("const.receive_opt.OPT_STATUS_LIST_OPT_SEND"));
        }

        // 現在のオプトステータスを取得
        $opt_status = config("const.receive_opt.OPT_STATUS_EITHER_NO");    // 初期
        $opt_in_flag = $user_data_list["opt_in_flag"];
        $opt_out_flag = $user_data_list["opt_out_flag"];
        if ($opt_in_flag && !$opt_out_flag) {
            $opt_status = config("const.receive_opt.OPT_STATUS_IN");   // オプトイン
        } elseif ($opt_in_flag && $opt_out_flag) {
            $opt_status = config("const.receive_opt.OPT_STATUS_OUT");  // オプトアウト
        }

        return view('receive_opt.opt_status', compact(
            'client_id',
            'user_data_list',
            'opt_status_list',
            'opt_status',
            'client_code',
            'user_id'
        ));
    }

    // 更新時の処理
    public function update(Request $request)
    {
        // リクエスト値
        $client_code = $request->client_code;           // 顧客コード
        $user_id = $request->user_id;                   // usersコレクションのID
        $update_opt_status = $request->opt_status;      // 変更後のオプトステータス

        $update_data = [];  // 更新データ格納用変数
        // 更新するオプトステータスに応じて、更新内容を設定
        switch ($update_opt_status) {
            case config("const.receive_opt.OPT_STATUS_IN"):
                // 「オプトイン」へと更新する場合
                $update_data = [
                    "opt_in_flag" => true
                    , "opt_out_flag" => false
                    , "opt_in_date" => $this->nowDate
                    , "opt_out_date" => ""
                    , "opt_status_change_date" => $this->nowDate
                ];
                break;
            case config("const.receive_opt.OPT_STATUS_OUT"):
                // 「オプトアウト」へと更新する場合
                $update_data = [
                    "opt_in_flag" => true
                    , "opt_out_flag" => true
                    , "opt_in_date" => ""
                    , "opt_out_date" => $this->nowDate
                    , "opt_status_change_date" => $this->nowDate
                ];
                break;
            case config("const.receive_opt.OPT_STATUS_EITHER_NO"):
                // 「初期」へと更新する場合
                $update_data = [
                    "opt_in_flag" => false
                    , "opt_out_flag" => false
                    , "opt_in_date" => ""
                    , "opt_out_date" => ""
                    , "opt_status_change_date" => $this->nowDate
                ];
                break;
        }

        // 更新
        $this->users_repository->updateOptStatus($update_data, $user_id, $client_code);

        // 表示用データをセット
        session()->flash('message', '設定を更新しました。');
        session()->flash('view_client_code', $client_code);
        session()->flash('view_user_id', $user_id);
        return redirect()->back();
    }
}
