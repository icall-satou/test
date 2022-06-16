<?php

namespace App\Http\Controllers\ReceiveCheck;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReceiveCheck\IndexRequest;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface;
use App\Repositories\iPAX_SELECT\L_ReplaceDomainRepositoryInterface;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class IndexController extends Controller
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

    public function index(IndexRequest $request) {
        $user = Auth::user();
        $client_id = $user->client_id;

        $carrier = "";
        $msg_date = [];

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
                }
            // 初回アクセス
            } else {
                $request->session()->forget('receive_check_search');
                $msg_date['from'] = "";
                $msg_date['to'] = "";

                // セッションに検索条件を保存
                $request ->session()->put('receive_check_search',[
                    'carrier' => $carrier,
                    'msg_date' => $msg_date,
                ]
                );
            }

        // 検索
        } else if ($method == "POST") {
            // フォームから検索条件を取得
            $carrier = $request->carrier;
            $msg_date = $request->msg_date;

            if (!empty($msg_date['from'])) {
                $msg_date['from'] = Carbon::parse($request->msg_date['from'])->format('Y-m-d H:i:00');
            }
            if (!empty($msg_date['to'])) {
                $msg_date['to'] = Carbon::parse($request->msg_date['to'])->format('Y-m-d H:i:59');
            }
    
            // セッションに検索条件を保存
            $request ->session()->put('receive_check_search',[
                'carrier' => $carrier,
                'msg_date' => $msg_date,
            ]);
        }

        $where_carrier = config('const.CARRIER_LIST.'.$carrier);
        $where_msg_date = $msg_date;

        // 顧客コード取得
        $client_code_list = $this->M_Client_repository->getClientCodeList($client_id)->pluck('client_code')->toArray();
        // 検索フォームの条件で受信時刻の新しい順に着弾メールデータを取得
        $mail_log_list = $this->L_ReplaceDomain_repository->getLatestDataBySearchForm($client_code_list, config('const.receive_check.GET_LIST_LIMIT_CNT'), $where_carrier, $where_msg_date);

        // キャリア一覧リストに「全キャリア」を追加してテンプレートにアサイン
        $carrier_list = collect(config('const.CARRIER_LIST'))->prepend('全キャリア', '');
        return view('receive_check.index', compact('mail_log_list','carrier_list','carrier','msg_date'));
    }

}
