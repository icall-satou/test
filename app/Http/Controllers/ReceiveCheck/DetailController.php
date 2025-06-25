<?php

namespace App\Http\Controllers\ReceiveCheck;

use App\Http\Controllers\Controller;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface;
use App\Repositories\iPAX_SELECT\L_ReplaceDomainRepositoryInterface;
use App\Repositories\iPAX_SELECT\L_CheckmailSendRepositoryInterface;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use PhpMimeMailParser\Parser;
class DetailController extends Controller
{
    protected $M_Client_repository;
    protected $L_ReplaceDomain_repository;
    protected $L_CheckmailSend_repository;

    const GET_TYPE_RECEIVE = 'receive';     // L_ReplaceDomainからメール取得するタイプ
    const GET_TYPE_SEND = 'send';           // L_CheckmailSendからメールを取得するタイプ

    public function __construct(
        M_ClientRepositoryInterface $M_Client_repository,
        L_ReplaceDomainRepositoryInterface $L_ReplaceDomain_repository,
        L_CheckmailSendRepositoryInterface $L_CheckmailSend_repository
    )
    {
        $this->M_Client_repository = $M_Client_repository;
        $this->L_ReplaceDomain_repository = $L_ReplaceDomain_repository;
        $this->L_CheckmailSend_repository = $L_CheckmailSend_repository;
    }

    public function index(Request $request) {
        $user = Auth::user();
        $client_id = $user->client_id;

        $log_id = $request->log_id;
        $type = $request->type;     // L_ReplaceDomainとL_CheckmailSend、どちらからメールデータを取得するか判定
        $mail_path = '';        // 各メールごとに設定されたメールパス
        $mail_base_path = "";   // メールファイル取得先のベースURL

        // ミドルウェアでエラーが発生した場合
        if (session()->has('fatal_error')) {
            // 一時的な対応
            abort(403);
        }

        // 顧客コード取得
        $client_code_list = $this->M_Client_repository->getClientCodeList($client_id)->client_code->pluck('client_code')->toArray();

        // ログIDから着弾メールデータを取得
        if ($type === self::GET_TYPE_RECEIVE) {
            $mail_log_data = $this->L_ReplaceDomain_repository->getDataByLogId($log_id, $client_code_list);
        } elseif ($type === self::GET_TYPE_SEND) {
            $mail_log_data = $this->L_CheckmailSend_repository->getDataByLogId($log_id, $client_code_list);
        }
        $mail_decode_data = [];
        $mail_raw_data = "";

        if (!empty($mail_log_data)) {
            $mail_log_client_code = explode('.', $mail_log_data->serv_name)[0];

            if ($type === self::GET_TYPE_RECEIVE) {
                // 着弾メールの場合
                $mail_path = $mail_log_data->mail_data_path;
                $mail_base_path = config('const.receive_check.GET_MAIL_FILE_BASE_URL');
            } elseif ($type === self::GET_TYPE_SEND) {
                // 未着弾メールの場合
                $mail_path = $mail_log_data->sent_data_path;
                $mail_base_path = config('const.receive_check.GET_SEND_MAIL_FILE_BASE_URL');
            }
            // 他顧客の着弾メールデータにアクセスしていないかチェック
            if (in_array($mail_log_client_code, $client_code_list) && !empty($mail_path)) {
                // メールファイルを取得
                // http://mail.ipaxcore.net:59630/mail_data/{client_code}/{carrier}/{mail_data_path}
                // 取得URL例 http://mail.ipaxcore.net:59630/mail_data//alr/yahoo/1654742487_bJeWt.txt
                $url = $mail_base_path.$mail_log_client_code.'/'.$mail_log_data->carrier.'/'.$mail_path;
                if ($mail_raw_data = @file_get_contents($url)) {
                    // メールファイルの解析
                    $parser = new Parser();
                    $parser->setText($mail_raw_data);

                    // ヘッダー情報の取得
                    foreach (config('const.receive_check.DISPLAY_MAIL_HEADER_LIST') as $key => $value) {
                        $mail_decode_data[$key] = $parser->getHeader($key);
                    }

                    // 本文の取得
                    $mail_decode_data['body']['text'] = $parser->getMessageBody('text');
                    $mail_decode_data['body']['html'] = $parser->getMessageBody('html');

                    // メールファイルの文字コード取得
                    $encoding = mb_strtolower($parser->getParts()[1]['charset']);

                    // htmlspecialchars関数でサポートしていない文字コードの場合、文字コードを指定せずにエスケープ処理する
                    if (!in_array($encoding, config('const.HTMLSPECIALCHARS_SUPPORT_CHAR_SET_LIST'))) {
                        $mail_raw_data = htmlspecialchars($mail_raw_data);
                    } else {
                        // エスケープ処理+メールデータの本文がエンコードされておらず、そのまま表示した際に文字化けしないよう文字コード変換
                        $mail_raw_data = mb_convert_encoding(htmlspecialchars($mail_raw_data, ENT_COMPAT, $encoding), 'UTF-8', $encoding);
                    }

                    // 宛先を示すメールヘッダー「To:」を削除して表示
                    $mail_raw_data = preg_replace(config('const.REGEXP_MAIL_KEYWORD_TO'), '', $mail_raw_data);

                    // キャリア別に、指定の宛先アドレスのマスク化対応を行う
                    $carrier = $mail_log_data['carrier'];
                    if (isset(config('const.REGEXP_MAIL_MASK')[$carrier])) {
                        foreach (config('const.REGEXP_MAIL_MASK')[$carrier] as $mail) {
                            $mail_raw_data = preg_replace('/'.$mail.'/u', config('const.MAIL_MASK'), $mail_raw_data);
                        }
                    }
                }
            }
        }

        return view('receive_check.detail', compact('mail_decode_data','mail_raw_data'));
    }

}
