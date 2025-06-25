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
    ) {
        $this->M_Client_repository = $M_Client_repository;
        $this->L_ReplaceDomain_repository = $L_ReplaceDomain_repository;
        $this->D_FromDomainGroup_repository = $D_FromDomainGroup_repository;
    }

    public function index(IndexRequest $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        //検索フォームを折り畳むかのフラグ(trueで畳む)
        $search_form_close_flag = false;

        //検索フォームで入力した条件
        $carrier = "";                          // キャリア
        $msg_date = [];                         // 受信日時
        $msg_send_date = [];                    // 送信日時
        $msg_date['from'] = "";
        $msg_date['to'] = "";
        $msg_send_date['from'] = "";
        $msg_send_date['to'] = "";
        $from_domain = "";                      // FROMドメイン
        $send_type = "";                        // 送信種別
        $mail_status = "";                      // 着弾状況
        $spam = null;                           // SPAM判定
        $from_domain_group = [];                // FROMドメイングループ
        $client_code = $request->client_code;   // 顧客コード ミドルウェアでチェック済みの値が入る

        // ミドルウェアでエラーが発生した場合
        if (session()->has('fatal_error')) {
            // 一時的な対応
            abort(403);
        }

        // セッションキー
        $search_key = 'receive_check_search';
        $page_num_key = 'receive_check_page_num_' . $client_code; // 現状削除等の操作がないため使用していない
        $sort_column_key = 'sort_column_receive_check_' . $client_code;
        $sort_order_key = 'sort_order_receive_check_' . $client_code;

        if (!session('deleted') && empty($request->change_client_code)) {
            // アクセス時にセッションを削除
            $request->session()->forget($search_key);
            $request->session()->forget($page_num_key);
            $request->session()->forget($sort_column_key);
            $request->session()->forget($sort_order_key);
        }

        // セッションからデータを取得
        $session = $request->session()->get($search_key);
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

        // ソート条件
        $sort_column_id = $request->session()->get($sort_column_key, config('const.receive_check.RECEIVE_CHECK_DATA_VIEW_ITEM_SORT.send_date'));
        $sort_column_name = array_search($sort_column_id, config('const.receive_check.RECEIVE_CHECK_DATA_VIEW_ITEM_SORT'));
        $sort_order = $request->session()->get($sort_order_key, 'desc');

        // キャリア一覧リストに「全キャリア」を追加してテンプレートにアサイン
        $carrier_list = collect(config('const.CARRIER_LIST'))->prepend('全キャリア', '');
        // SPAM判定の選択肢に「全て」を追加して、更に受信・迷惑の選択名にBOXを付けてテンプレートにアサイン
        $spam_list[""] = '全て';
        foreach (collect(config('const.SPAM_LIST')) as $key => $value) {
            $spam_list[$key] = $value . "BOX";
        }
        // 登録済みのFROMドメイングループリスト取得
        $from_domain_group_list = $this->D_FromDomainGroup_repository->getAll($client_code)->pluck('group_name', 'id');

        return view('receive_check.index', compact(
            'carrier_list',
            'carrier',
            'from_domain',
            'send_type',
            'mail_status',
            'msg_date',
            'msg_send_date',
            'spam',
            'spam_list',
            'from_domain_group_list',
            'from_domain_group',
            'client_code',
            'search_form_close_flag',
        ));
    }

    /**
     * ajaxでデータを取得
     * 画面内の検索・表示件数・ソートの変更に対応
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function data(Request $request)
    {
        if (!$request->ajax()) {
            return response()->json([]);
        }

        $user = Auth::user();
        $client_id = $user->client_id;
        $client_code = $request->client_code;

        // DataTablesパラメータを取得
        $draw = $request->input('draw', 1);
        $order = $request->input('order', []);
        $order = $order[0] ?? []; // 整形
        $page = (int)$request->input('page', 1); // 未使用 start/lengthから計算されたページ番号

        // セッションキー
        $sort_column_key = 'sort_column_receive_check_' . $client_code;
        $sort_order_key = 'sort_order_receive_check_' . $client_code;
        $display_count_key = 'receive_check_display_count_' . $client_code;
        $page_num_key = 'receive_check_page_num_' . $client_code; // 現状削除等の操作がないため使用していない

        /**
         * 検索フォームの条件
         */
        $where_param = [];

        // キャリア
        $carrier = $request->input('carrier', '');
        if (isset(config('const.CARRIER_LIST')[$carrier])) {
            $carrier = config('const.CARRIER_LIST')[$carrier];
        }
        $where_param['carrier'] = $carrier;

        // 受信日時
        $msg_date = $request->input('msg_date', []);
        $msg_date['from'] = $msg_date['from'] ?? '';
        $msg_date['to'] = $msg_date['to'] ?? '';
        $where_param['msg_date'] = $msg_date;

        // 送信日時
        $msg_send_date = $request->input('msg_send_date', []);
        $msg_send_date['from'] = $msg_send_date['from'] ?? '';
        $msg_send_date['to'] = $msg_send_date['to'] ?? '';
        $where_param['msg_send_date'] = $msg_send_date;

        // FROMドメイン
        $from_domain = $request->input('from_domain', '');
        // FROMドメインの処理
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

        // 送信種別
        $send_type = $request->input('send_type', '');
        $where_param['send_type'] = config('const.SEND_TYPE_LIST.name.' . $send_type);

        // 着弾状況
        $mail_status = $request->input('mail_status', '');
        $where_param['mail_status'] = config('const.MAIL_STATUS_LIST.' . $mail_status);

        // SPAM判定
        $where_param['spam'] = $request->input('spam', null);

        // FROMドメイングループ
        $from_domain_group = $request->input('from_domain_group', []);
        if (!empty($from_domain_group)) {
            $from_domain_group_ary = [];
            $from_domain_group_data = $this->D_FromDomainGroup_repository->getByIds($client_code, $from_domain_group);
            if (!$from_domain_group_data->isEmpty()) {
                foreach ($from_domain_group_data as $data) {
                    $from_domain_group_ary = array_merge($from_domain_group_ary, $data->from_domain_list_ary);
                }
            }
            $where_param['from_domain_group'] = $from_domain_group_ary;
        }

        /**
         * ソート条件
         */
        $sort_column_id = config('const.receive_check.RECEIVE_CHECK_DATA_VIEW_ITEM_SORT.send_date'); // デフォルト：ソート対象のカラム
        if (isset($order['column'])) {
            $sort_column_id = (int)$order['column'];
        }
        $sort_column_mapping = array_flip(config('const.receive_check.RECEIVE_CHECK_DATA_VIEW_ITEM_SORT'));

        // カラムIDから項目名を取得
        $sort_column_name = $sort_column_mapping[$sort_column_id] ?? 'send_date';
        $sort_order = $order['dir'] ?? 'desc';

        // ソート条件をwhere_paramに追加
        $where_param['sort_column'] = $sort_column_name;
        $where_param['sort_order'] = $sort_order;

        /**
         * 表示件数
         */
        $display_count = $request->input('length', config('const.DISPLAY_RESULT_COUNT.1')); // デフォルト100件

        /**
         * セッションに保存
         */
        session()->put($sort_column_key, $sort_column_id);
        session()->put($sort_order_key, $sort_order);
        session()->put($display_count_key, $display_count);
        session()->put($page_num_key, $page);

        session()->put('receive_check_search', [
            'carrier' => $where_param['carrier'],
            'msg_date' => $where_param['msg_date'],
            'msg_send_date' => $where_param['msg_send_date'],
            'from_domain' => $from_domain,
            'send_type' => $send_type,
            'mail_status' => $mail_status,
            'spam' => $where_param['spam'],
            'from_domain_group' => $from_domain_group,
        ]);

        /**
         * データ取得
         */
        $mail_log_list = $this->L_ReplaceDomain_repository->getLatestDataBySearchForm($client_code, $display_count, $where_param);

        $formatted_data = [];
        foreach ($mail_log_list as $mail_log) {
            // 送信種別の判定
            $serv_name = $mail_log->serv_name ?? '';
            $send_type_text = config('const.SEND_TYPE_LIST.name.ipax_select'); // デフォルト値

            foreach (config('const.SEND_TYPE_LIST.condition') as $key => $value) {
                if ($value['regexp'] !== '' && preg_match($value['regexp'], $serv_name)) {
                    $send_type_text = config('const.SEND_TYPE_LIST.name.' . $key);
                    break;
                }
            }

            // 日時のフォーマット
            $send_date = '';
            if (!empty($mail_log->send_date)) {
                $send_date = Carbon::parse($mail_log->send_date)->format('Y-m-d H:i:s');
            }

            $received_date = '';
            if (!empty($mail_log->received_date)) {
                $received_date = Carbon::parse($mail_log->received_date)->format('Y-m-d H:i:s');
            }

            // SPAM判定
            $spam_text = isset($mail_log->spam) ? config('const.SPAM_LIST.' . $mail_log->spam) : '';

            // アクションボタン生成
            $action = '';
            if (isset($mail_log->received_date)) {
                $action = '<button class="btn btn-block bg-gradient-info btn-xs" onclick="getDetail(' . $mail_log->mail_log_id . ', \'receive\')">確認</button>';
            } elseif (isset($mail_log->send_log_id)) {
                $action = '<button class="btn btn-block bg-gradient-info btn-xs" onclick="getDetail(' . $mail_log->send_log_id . ', \'send\')">確認</button>';
            }

            $formatted_data[] = [
                'send_date' => $send_date,
                'received_date' => $received_date,
                'carrier' => $mail_log->carrier ?? '',
                'domain' => $mail_log->domain ?? '',
                'send_type' => $send_type_text,
                'spam' => $spam_text,
                'action' => $action
            ];
        }

        // DataTablesのサーバーサイド処理が期待するJSON形式で返す
        return response()->json([
            'draw' => intval($draw),
            'recordsTotal' => $mail_log_list->total(),
            'recordsFiltered' => $mail_log_list->total(),
            'data' => $formatted_data,
            'current_page' => $mail_log_list->currentPage(),
            'last_page' => $mail_log_list->lastPage()
        ]);
    }
}
