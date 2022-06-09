<?php

namespace App\Http\Controllers\ReceiveCheck;

use App\Http\Controllers\Controller;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface;
use App\Repositories\iPAX_SELECT\L_ReplaceDomainRepositoryInterface;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use PhpMimeMailParser\Parser;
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

        $mail_decode_data = [];
        $mail_raw_data = "";

        // 他顧客の着弾メールデータにアクセスしていないかチェック
        if (in_array($mail_log_client_code, $client_code_list) && !empty($mail_log_data->mail_data_path)) {
            // メールファイルを取得
            // http://mail.ipaxcore.net:59630/mail_data/{client_code}/{carrier}/{mail_data_path}
            // 取得URL例 http://mail.ipaxcore.net:59630/mail_data//alr/yahoo/1654742487_bJeWt.txt
            $url = config('const.receive_check.GET_MAIL_FILE_BASE_URL').$mail_log_client_code.'/'.$mail_log_data->carrier.'/'.$mail_log_data->mail_data_path;
            $mail_raw_data = file_get_contents($url);

            // メールファイルの解析
            $parser = new Parser();
            $parser->setText($mail_raw_data);

            // ヘッダー情報の取得
            foreach (config('const.receive_check.DISPLAY_MAIL_HEADER_LIST') as $key => $value) {
                $mail_decode_data[$key] = $parser->getHeader($key);
            }

            // 本文の取得
            if ($parser->getParts()[1]['content-type'] == 'text/plain') {
                $mail_decode_data['is_html'] = 0; // 本文の形式(0:テキスト, 1:HTML)
                $mail_decode_data['body'] = $parser->getMessageBody('text');
            } else {
                $mail_decode_data['is_html'] = 1; // 本文の形式(0:テキスト, 1:HTML)
                $mail_decode_data['body'] = $parser->getMessageBody('html');
            }

            // 生のメールデータの本文がエンコードされていない場合に文字化けしないよう文字コード変換
            $encoding = $parser->getParts()[1]['charset'];
            $mail_raw_data = mb_convert_encoding(htmlspecialchars($mail_raw_data, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML401, $encoding), 'UTF-8', $encoding);
        }

        return view('receive_check.detail', compact('mail_decode_data','mail_raw_data'));
    }

}
