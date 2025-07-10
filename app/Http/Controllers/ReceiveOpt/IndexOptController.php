<?php

namespace App\Http\Controllers\ReceiveOpt;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReceiveOpt\ReceiveOptRequest;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;
use App\Repositories\filter\UsersRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class IndexOptController extends Controller
{
    protected $M_ClientCode_repository;
    protected $users_repository;

    const METHOD_MODE_GET = "GET";                  // GET送信
    const METHOD_MODE_POST = "POST";                // POST送信

    public function __construct(M_ClientCodeRepositoryInterface $M_ClientCode_repository, UsersRepositoryInterface $users_repository)
    {
        $this->M_ClientCode_repository = $M_ClientCode_repository;
        $this->users_repository = $users_repository;
    }

    public function index(ReceiveOptRequest $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;          // 顧客ID

        //検索フォームを折り畳むかフラグ(trueで畳む)
        $search_form_close_flag = false;

        //検索フォームで入力した条件
        $mail_address = "";                     // メールアドレス
        $opt_out_date = [];                     // オプトアウト時間
        $client_code = $request->client_code;   // 顧客コード ミドルウェアでチェック済みの値が入る

        // ミドルウェアでエラーが発生した場合
        // 管理コードチェック・MongoDB接続設定のエラー
        if (session()->has('fatal_error')) {
            // 他顧客のデータを閲覧しようとしている場合はエラートースト
            return view('receive_opt.index')
                ->withErrors(['errors' => '情報の取得に失敗しました。'])
                ->with('mail_address', $mail_address)
                ->with('opt_out_date', $opt_out_date)
                ->with('client_code', $client_code)
                ->with('search_form_close_flag', $search_form_close_flag);
        }

        // セッションキー
        $search_key = 'receive_opt_search';
        $page_num_key = 'receive_opt_page_num_' . $client_code;
        $sort_column_key = 'sort_column_receive_opt_' . $client_code;
        $sort_order_key = 'sort_order_receive_opt_' . $client_code;

        if (!session('deleted') && empty($request->change_client_code) && empty($request->btn_csv)) {
            // アクセス時にセッションを削除
            $request->session()->forget($search_key);
            $request->session()->forget($page_num_key);
            $request->session()->forget($sort_column_key);
            $request->session()->forget($sort_order_key);
        }

        // セッションからデータを取得
        $session = $request->session()->get($search_key);
        if (!empty($session)) {
            $mail_address = $session['mail_address'];
            $opt_out_date = $session['opt_out_date'];
        }

        // ソート条件
        $sort_column_id = $request->session()->get($sort_column_key, config('const.receive_opt.OPT_SEARCH_DATA_VIEW_ITEM_SORT.opt_out_date'));
        $sort_column_name = array_search($sort_column_id, config('const.receive_opt.OPT_SEARCH_DATA_VIEW_ITEM_SORT'));
        $sort_order = $request->session()->get($sort_order_key, 'desc');

        // getOptDataBySearchFormに渡す検索フォームの条件
        $where_param = [];
        $where_param['mail_address'] = $mail_address;
        $where_param['opt_out_date'] = $opt_out_date;
        $where_param['sort_column'] = $sort_column_name;
        $where_param['sort_order'] = $sort_order;
        $where_param['client_code'] = $client_code;

        if ($request->btn_csv) {
            // 「CSV出力」ボタン押下時は、現在表示中のデータをCSV出力する
            $csv_data = $this->users_repository->getOptDataBySearchForm(0, $where_param);
            $this->createNowResultCsv($csv_data);
        }

        return view('receive_opt.index', compact(
            'mail_address',
            'opt_out_date',
            'client_code',
            'search_form_close_flag'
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
        if (session()->has('fatal_error') || !$request->ajax()) {
            // 他顧客のデータを閲覧しようとしている場合はエラー
            return response()->json([]);
        }

        $client_code = $request->client_code;
        $sort_column_id = config('const.receive_opt.OPT_SEARCH_DATA_VIEW_ITEM_SORT.opt_out_date'); // デフォルト：ソート対象のカラム
        $sort_column_name = 'opt_out_date'; // デフォルト：ソート対象のカラム
        $sort_order = 'desc'; // デフォルト：降順

        // DataTablesパラメータを取得
        $draw = $request->input('draw', 1);
        $order = $request->input('order', []);
        $order = $order[0] ?? []; //整形
        $page = (int)$request->input('page', 1); // start/lengthから計算されたページ番号

        // 権限チェック（サーバーサイドで毎回実行）
        $can_opt_view = Gate::allows('auth_view', 'OPT'); // 情報表示権限
        $can_opt_wildcard = Gate::allows('auth_view_wildcard'); // ワイルドカードフラグ
        $manage_auth_flag = Gate::allows('manage_auth'); // アイコールIPチェック
        $can_opt_delete = Gate::allows('auth_delete', 'OPT'); // OPT+の削除権限

        // セッションキー
        $sort_column_key = 'sort_column_receive_opt_' . $client_code;
        $sort_order_key = 'sort_order_receive_opt_' . $client_code;
        $display_count_key = 'receive_opt_display_count_' . $client_code;
        $page_num_key = 'receive_opt_page_num_' . $client_code;

        /**
         * 検索フォームの条件
         */
        $where_param = [];
        $where_param['mail_address'] = $request->input('mail_address', '');
        $where_param['client_code'] = $client_code;

        // オプトアウト日時の処理
        $opt_out_date = $request->input('opt_out_date', []);
        $opt_out_date['from'] = $opt_out_date['from'] ?? '';
        $opt_out_date['to'] = $opt_out_date['to'] ?? '';

        if (!empty($opt_out_date['from'])) {
            $opt_out_date['from'] = Carbon::parse($opt_out_date['from'])->format('Y-m-d H:i:00');
        }
        if (!empty($opt_out_date['to'])) {
            $opt_out_date['to'] = Carbon::parse($opt_out_date['to'])->format('Y-m-d H:i:59');
        }
        $where_param['opt_out_date'] = $opt_out_date;

        /**
         * ソート条件
         * sort_column_id：DataTablesの仕様上、カラムを整数で管理するためのID(orderオプション)
         * sort_column_name：検索用にjsで追加したカラム名
         * sort_order：desc or asc
         */
        $where_param['sort_column'] = $request->input('sort_column', $sort_column_name); // 検索はカラム名で管理
        $where_param['sort_order'] = $request->input('sort_order', session()->get($sort_order_key, $sort_order));

        /**
         * 表示件数
         */
        $display_count = $request->input('length', config('const.DISPLAY_RESULT_COUNT.1')); // デフォルト100件

        /**
         * セッションに保存
         */
        // sort_columnはDataTableの仕様上、整数で管理する
        session()->put($sort_column_key, (int)($order['column'] ?? $sort_column_id)); // このソートをbladeで初期値として設定
        session()->put($sort_order_key, $order['dir'] ?? $sort_order);

        session()->put('receive_opt_search', [
            'mail_address' => $where_param['mail_address'],
            'opt_out_date' => $where_param['opt_out_date'],
        ]);

        session()->put($display_count_key, $display_count);
        session()->put($page_num_key, $page);

        /**
         * データ取得
         */
        $opt_data_list = $this->users_repository->getOptDataBySearchForm(
            $display_count,
            $where_param,
            $page
        );

        // Ajaxリクエストの場合はJSON形式で返す
        $formatted_data = [];
        $can_opt_delete = Gate::allows('auth_delete', 'OPT');

        foreach ($opt_data_list as $opt_data) {
            $mail_address = $opt_data['mail_address'];

            // メールアドレスのマスク処理
            if (!$can_opt_view && !$can_opt_wildcard) {
                // 表示権限も無く、ワイルドカードフラグが無効の場合はマスク処理
                $mail_address = str_repeat('*', strlen($mail_address));
            }

            // オプトステータス
            $opt_status = '';
            if ($opt_data['opt_in_flag'] && !$opt_data['opt_out_flag']) {
                $opt_status = config('const.receive_opt.OPT_STATUS_LIST.1');
            } elseif ($opt_data['opt_in_flag'] && $opt_data['opt_out_flag']) {
                $opt_status = config('const.receive_opt.OPT_STATUS_LIST.2');
            } elseif (!$opt_data['opt_in_flag'] && !$opt_data['opt_out_flag']) {
                $opt_status = config('const.receive_opt.OPT_STATUS_LIST.3');
            }

            // アクションボタン生成
            $action = '';
            if ($can_opt_delete) {
                $action = '<button class="btn btn-block bg-gradient-danger btn-xs" onclick="getDetail(\'/receive_opt/opt_delete/' . $client_code . '/' . $opt_data['_id'] . '\')">削除</button>';
            } else {
                $action = '<button class="btn btn-block bg-gradient-danger btn-xs" disabled>削除</button>';
            }

            $formatted_data[] = [
                'mail_address' => $mail_address,
                'opt_out_status' => $opt_status,
                'opt_out_date' => $opt_data['opt_out_date'] ?? '',
                'action' => $action
            ];
        }

        // DataTablesのサーバーサイド処理が期待するJSON形式で返す
        return response()->json([
            'draw' => intval($draw),
            'recordsTotal' => $opt_data_list->total(),
            'recordsFiltered' => $opt_data_list->total(),
            'data' => $formatted_data,
            'current_page' => $opt_data_list->currentPage(),
            'last_page' => $opt_data_list->lastPage(),
            'next_cursor_id' => $opt_data_list->next_cursor_id ?? null
        ]);
    }


    /**
     * CSVファイル生成処理
     *
     * @param   array   $data   CSVファイルに出力するデータ
     * @return  void
     */
    public function createNowResultCsv($data)
    {
        // CSVファイル名
        $now_date = Carbon::now()->format('YmdHis');
        $filename = $now_date . ".csv";

        header('Content-Type: application/octet-stream');
        header("Content-Disposition: attachment; filename=$filename");
        header('Content-Transfer-Encoding: binary');

        // CSVファイル生成
        $fp = fopen('php://output', 'w');
        stream_filter_append($fp, 'convert.iconv.UTF-8/CP932//TRANSLIT', STREAM_FILTER_WRITE);

        // CSVヘッダー書き込み
        $header = config('const.receive_opt.OPT_SEARCH_DATA_VIEW_ITEM');

        // 項目「操作」は不要なので、除外
        unset($header[array_search("操作", $header)]);
        fputcsv($fp, $header, ',', '"');

        // CSV中身
        foreach ($data as $value) {
            // オプトステータス
            $opt_status = config("const.receive_opt.OPT_STATUS_LIST." . config('const.receive_opt.OPT_STATUS_EITHER_NO'));
            if ($value["opt_in_flag"] && !$value["opt_out_flag"]) {
                $opt_status = config("const.receive_opt.OPT_STATUS_LIST." . config('const.receive_opt.OPT_STATUS_IN'));
            } elseif ($value["opt_in_flag"] && $value["opt_out_flag"]) {
                $opt_status = config("const.receive_opt.OPT_STATUS_LIST." . config('const.receive_opt.OPT_STATUS_OUT'));
            }

            $opt_mail_address = "";         // メールアドレス
            $opt_out_date = "";             // オプトアウト時間
            // ※空のデータが1つでもあるとエラーになるため、issetで値があるか確認
            if (isset($value["opt_out_date"])) {
                $opt_out_date = $value["opt_out_date"];
            }
            if (isset($value["mail_address"])) {
                $opt_mail_address = $value["mail_address"];
            }

            // CSVファイルの中身を設定
            $csv_data = array(
                $opt_mail_address,              // メールアドレス
                $opt_status,                    // オプトステータス
                $opt_out_date                   // オプトアウト時間
            );

            fputcsv($fp, $csv_data, ',', '"');
        }
        fclose($fp);
        exit;
    }
}
