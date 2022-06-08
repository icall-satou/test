<?php

namespace App\Http\Controllers\ReceiveCheck;

use App\Http\Controllers\Controller;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface;
use App\Repositories\iPAX_SELECT\L_ReplaceDomainRepositoryInterface;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DetailController extends Controller
{
    protected $M_Client_repository;
    protected $L_ReplaceDomain_repository;

    public function __construct(
        M_ClientRepositoryInterface $M_Client_repository,
        L_ReplaceDomainRepositoryInterface $L_ReplaceDomain_repository
    )
    {
        $this->M_Client_repository = $M_Client_repository;
        $this->L_ReplaceDomain_repository = $L_ReplaceDomain_repository;
    }

    public function index(Request $request) {
        $user = Auth::user();
        $client_id = $user->client_id;

        $log_id = $request->log_id;

        // 顧客コード取得
        $client_code_list = $this->M_Client_repository->getClientCodeList($client_id)->pluck('client_code')->toArray();

        // ログIDから着弾メールデータを取得
        $mail_log_data = $this->L_ReplaceDomain_repository->getDataByLogId($log_id, $client_code_list);

        $mail_log_client_code = explode('.', $mail_log_data->serv_name)[0];

        $mail_contents = "";

        // 他顧客の着弾メールデータにアクセスしていないかチェック
        if (in_array($mail_log_client_code, $client_code_list) && !empty($mail_log_data->mail_data_path)) {
            // メールファイルを取得
            // http://mail.ipaxcore.net:59630/mail_data/{client_code}/{carrier}/{mail_data_path}
            $url = config('const.receive_check.IPAX_MAIL_SERVER_URL').'/'.$mail_log_client_code.'/'.$mail_log_data->carrier.'/'.$mail_log_data->mail_data_path;
            \Debugbar::info($url);
            $mail_raw_data = file_get_contents($url);
            
            $mail_decode_data = \Mail_mimeDecode::decode($mail_raw_data);
            \Debugbar::info($mail_decode_data);
        }
        $mail_contents = htmlspecialchars($mail_contents);
        \Debugbar::info($mail_contents);

        return view('receive_check.detail', compact('mail_contents'));
    }

}
