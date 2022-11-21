<?php

namespace App\Http\Controllers\ReceiveCheck;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReceiveCheck\IndexRequest;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface;
use App\Repositories\iPAX_SELECT\L_ReplaceDomainRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\FromDomainGroup\D_FromDomainGroupRepositoryInterface;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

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

    public function index(IndexRequest $request) {
        $user = Auth::user();
        $client_id = $user->client_id;

        //検索フォームで入力した条件
        $carrier = "";
        $msg_date = [];
        $msg_send_date = [];
        $from_domain = "";
        $send_type = "";
        $mail_status = "";
        $spam = null;
        $from_domain_group = [];

        $method = $request->method();
        // 初回アクセス・ページ移動
        if ($method == "GET") {
            // ページ移動
            if (!empty($request->page)) {
                // セッションから検索条件を取得
                $session = $request->session()->get('receive_check_search');
                if (!empty($session)) {
                    $carrier = $session['carrier'];
                    $msg_date = $session['msg_date'];
                    $msg_send_date = $session['msg_send_date'];
                    $from_domain = $session['from_domain'];
                    $send_type = $session['send_type'];
                    $mail_status = $session['mail_status'];
                    $spam = $session['spam'];
                    $from_domain_group = $session['from_domain_group'];
                }
            // 初回アクセス
            } else {
                $request->session()->forget('receive_check_search');
                $msg_date['from'] = "";
                $msg_date['to'] = "";
                $msg_send_date['from'] = "";
                $msg_send_date['to'] = "";

                // セッションに検索条件を保存
                $request ->session()->put('receive_check_search',[
                    'carrier' => $carrier,
                    'msg_date' => $msg_date,
                    'msg_send_date' => $msg_send_date,
                    'from_domain' => $from_domain,
                    'send_type' => $send_type,
                    'mail_status' => $mail_status,
                    'spam' => $spam,
                    'from_domain_group' => $from_domain_group,
                ]
                );
            }

        // 検索
        } else if ($method == "POST") {
            // フォームから検索条件を取得
            $carrier = $request->carrier;
            $msg_date = $request->msg_date;
            $msg_send_date = $request->msg_send_date;
            $from_domain = $request->from_domain;
            $send_type = $request->send_type;
            $mail_status = $request->mail_status;
            $spam = $request->spam;
            $from_domain_group = $request->from_domain_group;

            if (!empty($msg_date['from'])) {
                $msg_date['from'] = Carbon::parse($request->msg_date['from'])->format('Y-m-d H:i:00');
            }
            if (!empty($msg_date['to'])) {
                $msg_date['to'] = Carbon::parse($request->msg_date['to'])->format('Y-m-d H:i:59');
            }

            if (!empty($msg_send_date['from'])) {
                $msg_send_date['from'] = Carbon::parse($request->msg_send_date['from'])->format('Y-m-d H:i:00');
            }
            if (!empty($msg_send_date['to'])) {
                $msg_send_date['to'] = Carbon::parse($request->msg_send_date['to'])->format('Y-m-d H:i:59');
            }

            // セッションに検索条件を保存
            $request ->session()->put('receive_check_search',[
                'carrier' => $carrier,
                'msg_date' => $msg_date,
                'msg_send_date' => $msg_send_date,
                'from_domain' => $from_domain,
                'send_type' => $send_type,
                'mail_status' => $mail_status,
                'spam' => $spam,
                'from_domain_group' => $from_domain_group,
            ]);
        }

        // getLatestDataBySearchFormに渡す検索フォームの条件
        $where_param = [];
        $where_param['carrier'] = config('const.CARRIER_LIST.'.$carrier);
        $where_param['msg_date'] = $msg_date;
        $where_param['msg_send_date'] = $msg_send_date;
        $where_param['send_type'] = config('const.SEND_TYPE_LIST.name.'.$send_type);
        $where_param['mail_status'] = config('const.MAIL_STATUS_LIST.'.$mail_status);
        $where_param['spam'] = $spam;
        // FROMドメイングループ
        if (!empty($from_domain_group)) {
            $from_domain_group_ary = [];
            if (!empty($from_domain_group)) {
                $from_domain_group_data = $this->D_FromDomainGroup_repository->getByIds($client_id, $from_domain_group);
                if (!$from_domain_group_data->isEmpty()) {
                    foreach ($from_domain_group_data as $data) {
                        $from_domain_group_ary = array_merge($from_domain_group_ary, $data->from_domain_list_ary);
                    }
                }
            }
            $where_param['from_domain_group'] = $from_domain_group_ary;
        }

        // FROMドメイン（テキストエリア）を整形して配列化
        $from_domain_list = [];
        if (!empty($from_domain)) {
            $tmp_from_domain_list = str_replace(array("\r\n", "\r", "\n", "\\r\\n", "\\r", "\\n"), "\\n", $from_domain);
            $tmp_from_domain_list = explode("\\n", $tmp_from_domain_list);
            $tmp_from_domain_list = array_map('trim', $tmp_from_domain_list);
            // 空要素を除外する
            $tmp_from_domain_list = array_filter($tmp_from_domain_list, 'strlen');
            // ドメインを全て小文字に統一する
            $from_domain_list = array_map('strtolower', $tmp_from_domain_list);
        }
        $where_param['from_domain_list'] = $from_domain_list;

        // 顧客コード取得
        $client_code_list = $this->M_Client_repository->getClientCodeList($client_id)->pluck('client_code')->toArray();
        // 検索フォームの条件で送信時刻の新しい順に着弾メールデータを取得
        $mail_log_list = $this->L_ReplaceDomain_repository->getLatestDataBySearchForm($client_code_list, config('const.receive_check.GET_LIST_LIMIT_CNT'), $where_param);
        // キャリア一覧リストに「全キャリア」を追加してテンプレートにアサイン
        $carrier_list = collect(config('const.CARRIER_LIST'))->prepend('全キャリア', '');
        // SPAM判定の選択肢に「全て」を追加して、更に受信・迷惑の選択名にBOXを付けてテンプレートにアサイン
        $spam_list[""] = '全て';
        foreach (collect(config('const.SPAM_LIST')) as $key => $value) {
            $spam_list[$key] = $value."BOX";
        }
        // 登録済みのFROMドメイングループリスト取得
        $from_domain_group_list = $this->D_FromDomainGroup_repository->getAll($client_id)->pluck('group_name', 'id');

        return view('receive_check.index', compact('mail_log_list', 'carrier_list', 'carrier', 'from_domain', 'send_type', 'mail_status', 'msg_date', 'msg_send_date', 'spam', 'spam_list', 'from_domain_group_list', 'from_domain_group'));
    }

}
