<?php

namespace App\Http\Controllers\SearchBounce;

use App\Http\Controllers\Controller;
use App\Http\Requests\SearchBounce\SearchBounceRequest;
use App\Http\Requests\SearchBounce\DeleteBounceRequest;
use App\Http\Requests\SearchBounce\BulkDeleteBounceRequest;
use App\Repositories\filter\BounceUsersRepositoryInterface;
use App\Repositories\filter\SesStatisticsRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Gate;

class SearchBounceController extends Controller
{
    protected $BounceUsers_repository;
    protected $Ses_statistics_repository;

    const METHOD_MODE_GET = "GET";                  // GET送信
    const METHOD_MODE_POST = "POST";                // POST送信
    const INSTANCE_NAME = "postfix-1";              // postfixのインスタンス名

    public function __construct(
        BounceUsersRepositoryInterface $BounceUsers_repository,
        SesStatisticsRepositoryInterface $Ses_statistics_repository
    ) {
        $this->BounceUsers_repository = $BounceUsers_repository;
        $this->Ses_statistics_repository = $Ses_statistics_repository;
    }

    /**
     * バウンスデータ検索画面
     *
     * @param SearchBounceRequest $request
     * @return \Illuminate\View\View
     */
    public function index(SearchBounceRequest $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;          // 顧客ID

        //検索フォームを折り畳むかのフラグ(trueで畳む)
        $search_form_close_flag = false;

        //検索フォームで入力した条件
        $client_code = $request->client_code;   // 顧客コード ミドルウェアでチェック済みの値が入る
        $mail_address = "";                     // メールアドレス
        $send_date = [];                        // バウンス判定日時
        $send_date['from'] = "";
        $send_date['to'] = "";
        $type = "";                             // バウンスタイプ
        $sub_type = "";                         // ステータス
        $simple_error = '';                      // 送信管理

        // バウンスタイプ一覧リストに「全て」を追加してテンプレートにアサイン
        $type_list = collect(config('const.search_bounce.TYPE_LIST'))->prepend('全て', '');

        // SESの統計に関する情報
        $now = Carbon::now();
        $yesterday = Carbon::now()->subDay();
        $send_count = 0;   // 送信数
        $bounce_count = 0; // バウンス数
        $bounce_rate = "0.00";  // バウンス率
        $decimal_point = 2; // 小数点以下の桁数

        // bounceデータ削除の権限を取得（ビューコンポーザーで未定義のため）
        $bounce_delete_flag = Gate::allows('delete_bounce', $client_code);

        // ミドルウェアでエラーが発生した場合
        // 管理コードチェック・MongoDB接続設定のエラー
        if (session()->has('fatal_error')) {
            return view('search_bounce.index')
                ->withErrors(['errors' => '情報の取得に失敗しました。'])
                ->with('mail_address', $mail_address)
                ->with('send_date', $send_date)
                ->with('type_list', $type_list)
                ->with('type', $type)
                ->with('sub_type', $sub_type)
                ->with('simple_error', $simple_error)
                ->with('yesterday', $yesterday)
                ->with('now', $now)
                ->with('bounce_rate', $bounce_rate)
                ->with('client_code', $client_code)
                ->with('search_form_close_flag', $search_form_close_flag)
                ->with('bounce_delete_flag', $bounce_delete_flag);
        }

        // SESの統計情報を取得
        $ses_data = $this->Ses_statistics_repository->getSesStatistics($client_id, $client_code, self::INSTANCE_NAME);
        $last_one_day = collect();

        if (!empty($ses_data)) {
            $ses_data = $ses_data['SendDataPoints'];

            // 直近24時間のデータポイントをコレクションで取得
            $last_one_day = collect($ses_data)->filter(function ($data_point) use ($yesterday) {
                // 現在時刻から24時間以内のデータポイントを選択
                // greaterThanOrEqualToは引数の日時よりも後の日時ならtrueを返す
                return $data_point['Timestamp']->greaterThanOrEqualTo($yesterday);
            });
        }
        // バウンス率を計算
        $send_count = $last_one_day->sum('DeliveryAttempts');
        $bounce_count = $last_one_day->sum('Bounces');
        if ($send_count != 0) {
            $bounce_rate = number_format(round($bounce_count / $send_count * 100, $decimal_point), $decimal_point);
        }

        // セッションキー
        $search_key = 'search_bounce';
        $page_num_key = 'search_bounce_page_num_' . $client_code;
        $sort_column_key = 'sort_column_search_bounce_' . $client_code;
        $sort_order_key = 'sort_order_search_bounce_' . $client_code;

        if (!session('deleted') && empty($request->change_client_code) && empty($request->btn_csv)) {
            // 初回アクセス時にセッションを削除
            $request->session()->forget($search_key);
            $request->session()->forget($page_num_key);
            $request->session()->forget($sort_column_key);
            $request->session()->forget($sort_order_key);
        }

        // セッションからデータを取得
        $session = $request->session()->get($search_key);
        if (!empty($session)) {
            $mail_address = $session['mail_address'];
            $send_date = $session['send_date'];
            $type = $session['type'];
            $sub_type = $session['sub_type'];
            $simple_error = $session['simple_error'];
        }

        // ソート条件
        $sort_column_id = $request->session()->get($sort_column_key, config('const.search_bounce.BOUNCE_SEARCH_DATA_VIEW_ITEM_SORT.send_date'));
        $sort_column_name = array_search($sort_column_id, config('const.search_bounce.BOUNCE_SEARCH_DATA_VIEW_ITEM_SORT'));
        $sort_order = $request->session()->get($sort_order_key, 'desc');

        $where_param = [
            'mail_address' => $mail_address,
            'send_date' => $send_date,
            'type' => $type,
            'sub_type' => $sub_type,
            'simple_error' => $simple_error,
            'sort_column' => $sort_column_name,
            'sort_order' => $sort_order,
            'client_code' => $client_code
        ];

        if ($request->btn_csv) {
            // 「CSV出力」ボタン押下時は、現在表示中のデータをCSV出力する
            $csv_data = $this->BounceUsers_repository->getOptBounceDataBySearchForm(0, $client_code, $where_param);
            $this->createNowResultCsv($csv_data);
        }

        // 一括削除データカウント
        $bulk_delete_count = $this->BounceUsers_repository->getBulkDeleteDataCount($client_code);

        return view('search_bounce.index', compact(
            'mail_address',
            'send_date',
            'type',
            'sub_type',
            'type_list',
            'simple_error',
            'client_code',
            'now',
            'yesterday',
            'bounce_rate',
            'bulk_delete_count',
            'search_form_close_flag',
            'bounce_delete_flag'
        ));
    }

    /**
     * バウンスデータ削除モーダル表示
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function modalDelete(Request $request)
    {
        $client_id = Auth::user()->client_id;
        $client_code = $request->client_code;
        $id = $request->id;

        // ミドルウェアでエラーが発生した場合
        // 管理コードチェック・MongoDB接続設定のエラー
        if (session()->has('fatal_error')) {
            return redirect()->back()->withErrors(['errors' => '削除に失敗しました']);
        }

        $where_param['id'] = $id;

        // バウンスデータを取得
        $data = $this->BounceUsers_repository->getOptBounceDataBySearchForm(0, $client_code, $where_param)->first();

        if (empty($data)) {
            return response()->json(['errors' => '削除対象のデータが見つかりませんでした'], 400);
        }

        return view('search_bounce.modal_delete', compact('client_code', 'data'));
    }

    /**
     * 「bounce_users」「bounce_users_detail」「awsサプレッションリスト」の3つのテーブルから、
     * 指定のメールアドレスのデータを削除
     *
     * @param DeleteBounceRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete(DeleteBounceRequest $request)
    {
        $client_id = Auth::user()->client_id;
        $client_code = $request->client_code;
        $mail_address = $request->mail_address;

        // ミドルウェアでエラーが発生した場合
        // 管理コードチェック・MongoDB接続設定のエラー
        if (session()->has('fatal_error')) {
            return redirect()->back()->withErrors(['errors' => '削除に失敗しました']);
        }

        try {
            // バウンスデータを削除
            $this->BounceUsers_repository->deleteRelationBounceData($client_code, $mail_address);
            return $this->redirectWithTabId('search_bounce.index', ['client_code' => $client_code])
                ->with('deleted', true)
                ->with('message', '削除しました');
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return $this->redirectWithTabId('search_bounce.index', ['client_code' => $client_code])
                ->with('deleted', false)
                ->withErrors(['errors' => '削除に失敗しました']);
        }
    }


    /**
     * バウンスデータ一括削除モーダル表示
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function modalBulkDelete(Request $request)
    {
        $client_code = $request->client_code;
        $bulk_where_data = [];
        $where_param = $request->where_param ?? [];
        $data_count = $request->data_count ?? 0;
        $default = '全て';
        // バウンスタイプ一覧リスト
        $sub_type_list = config('const.search_bounce.SUB_TYPE_PERMANENT_LIST')
            + config('const.search_bounce.SUB_TYPE_TRANSIENT_LIST')
            + config('const.search_bounce.SUB_TYPE_UNDETERMINED_LIST');

        // バウンスデータが存在しない場合
        if (empty($data_count)) {
            return response()->json(['errors' => '削除対象のデータが見つかりませんでした'], 400);
        }

        // jsonで送信されているため、キーが[from]や[to]となっている
        if (isset($where_param['send_date[from]'])) {
            $where_param['send_date']['from'] = $where_param['send_date[from]'];
        } else {
            $where_param['send_date']['from'] = null;
        }

        if (isset($where_param['send_date[to]'])) {
            $where_param['send_date']['to'] = $where_param['send_date[to]'];
        } else {
            $where_param['send_date']['to'] = null;
        }

        // 正しいキーに変換後、検索条件を保存
        $bulk_where_data = $where_param;

        // メールアドレスを確認
        if (!isset($where_param['mail_address'])) {
            $where_param['mail_address'] = $default;
        }

        // バウンス判定日時を確認
        if (!isset($where_param['send_date']['from']) && !isset($where_param['send_date']['to'])) {
            $where_param['send_date'] = $default;
        }

        // バウンスタイプを確認
        if (!isset($where_param['type'])) {
            $where_param['type'] = $default;
        }

        // ステータスを確認
        if (!isset($where_param['sub_type'])) {
            $where_param['sub_type'] = $default;
        } elseif (isset($sub_type_list[$where_param['sub_type']])) {
            $where_param['sub_type'] = $sub_type_list[$where_param['sub_type']];
        }

        // 送信管理を確認
        if (!isset($where_param['simple_error'])) {
            $where_param['simple_error'] = $default;
        }

        return view('search_bounce.modal_bulk_delete', compact(
            'client_code',
            'bulk_where_data',
            'where_param',
            'data_count'
        ));
    }

    /**
     * バウンスデータ一括削除
     * バウンスデータを一括削除するためのデータを保存
     *
     * @param BulkDeleteBounceRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function bulkDelete(BulkDeleteBounceRequest $request)
    {
        $client_id = Auth::user()->client_id;
        $client_code = $request->client_code;
        $where_param = $request->where_param;

        // ミドルウェアでエラーが発生した場合
        // 管理コードチェック・MongoDB接続設定のエラー
        if (session()->has('fatal_error')) {
            return redirect()->back()->withErrors(['errors' => '削除に失敗しました']);
        }

        // バウンス判定日時を調整
        $where_param['send_date']['from'] =
            $where_param['send_date']['from'] ? Carbon::parse($where_param['send_date']['from'])->format('Y-m-d H:i:s') : null;

        $where_param['send_date']['to'] =
            $where_param['send_date']['to'] ? Carbon::parse($where_param['send_date']['to'])->format('Y-m-d H:i:s') : null;

        $result_bounce_data = $this->BounceUsers_repository->getOptBounceDataBySearchForm(0, $client_code, $where_param);

        // メールアドレスリストを取得
        $mail_address_list = $result_bounce_data->pluck('mail_address')->toArray();

        // 一括削除用のデータを保存
        try {
            $this->BounceUsers_repository->saveBulkDeleteData($client_code, $mail_address_list);
            return $this->redirectWithTabId('search_bounce.index', ['client_code' => $client_code])
                ->with('deleted', true)
                ->with('message', '削除データを保存しました');
        } catch (\Exception $e) {
            return $this->redirectWithTabId('search_bounce.index', ['client_code' => $client_code])
                ->with('deleted', true)
                ->withErrors(['errors' => $e->getMessage()]);
        }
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
        $header = config('const.search_bounce.BOUNCE_SEARCH_DATA_VIEW_ITEM');
        fputcsv($fp, $header, ',', '"');

        // CSV中身
        foreach ($data as $value) {
            $type = "";         // バウンスタイプ
            $sub_type = "";     // ステータス
            $simple_error = null;  // 送信管理
            if (isset(config('const.search_bounce.TYPE_LIST')[$value["type"]])) {
                $type = config('const.search_bounce.TYPE_LIST')[$value["type"]];
            }
            if (isset(config('const.search_bounce.SUB_TYPE_LIST')[$value["sub_type"]])) {
                $sub_type = config('const.search_bounce.SUB_TYPE_LIST')[$value["sub_type"]];
            }
            if (isset($value["simple_error_flag"])) {
                $simple_error = $value["simple_error_flag"] ?
                    config('const.search_bounce.SIMPLE_ERROR_LIST')[config('const.search_bounce.SIMPLE_ERROR_PAUSE')] :
                    config('const.search_bounce.SIMPLE_ERROR_LIST')[config('const.search_bounce.SIMPLE_ERROR_BLOCK')];
            }

            // CSVファイルの中身を設定
            $csv_data = array(
                $value["mail_address"], // メールアドレス
                $value["send_date"],    // バウンス判定日時
                $type,                  // バウンスタイプ
                $sub_type,              // ステータス
                $simple_error,          // 送信管理
            );
            fputcsv($fp, $csv_data, ',', '"');
        }
        fclose($fp);
        exit;
    }

    /**
     * Ajaxでデータを取得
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

        $user = Auth::user();
        $client_id = $user->client_id;
        $client_code = $request->client_code;
        $sort_column_id = config('const.search_bounce.BOUNCE_SEARCH_DATA_VIEW_ITEM_SORT.send_date'); // デフォルト：バウンス判定日時
        $sort_column_name = 'send_date'; // デフォルト：ソート対象のカラム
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
        $bounce_delete_flag = Gate::allows('delete_bounce', $client_code); // バウンスデータ削除権限

        // セッションキー
        $sort_column_key = 'sort_column_search_bounce_' . $client_code;
        $sort_order_key = 'sort_order_search_bounce_' . $client_code;
        $display_count_key = 'search_bounce_display_count_' . $client_code;
        $page_num_key = 'search_bounce_page_num_' . $client_code;

        /**
         * 検索フォームの条件
         */
        $where_param = [];
        $where_param['mail_address'] = $request->input('mail_address', '');
        $where_param['type'] = $request->input('type', '');
        $where_param['sub_type'] = $request->input('sub_type', '');
        $where_param['simple_error'] = $request->input('simple_error', '');
        $where_param['client_code'] = $client_code;

        // バウンス判定日時の処理
        $send_date = $request->input('send_date', []);
        $send_date['from'] = $send_date['from'] ?? '';
        $send_date['to'] = $send_date['to'] ?? '';

        if (!empty($send_date['from'])) {
            $send_date['from'] = Carbon::parse($send_date['from'])->format('Y-m-d H:i:00');
        }
        if (!empty($send_date['to'])) {
            $send_date['to'] = Carbon::parse($send_date['to'])->format('Y-m-d H:i:59');
        }
        $where_param['send_date'] = $send_date;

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

        session()->put('search_bounce', [
            'mail_address' => $where_param['mail_address'],
            'send_date' => $where_param['send_date'],
            'type' => $where_param['type'],
            'sub_type' => $where_param['sub_type'],
            'simple_error' => $where_param['simple_error'],
        ]);

        session()->put($display_count_key, $display_count);
        session()->put($page_num_key, $page);

        /**
         * データ取得
         */
        $bounce_data_list = $this->BounceUsers_repository->getOptBounceDataBySearchForm($display_count, $client_code, $where_param, $page);

        // 一括削除データカウント
        $bulk_delete_count = $this->BounceUsers_repository->getBulkDeleteDataCount($client_code);

        // Ajaxリクエストの場合はJSON形式で返す
        $formatted_data = [];

        foreach ($bounce_data_list as $data) {
            $mail_address = $data['mail_address'];

            // メールアドレスのマスク処理
            if (!$can_opt_view && !$can_opt_wildcard) {
                // 表示権限も無く、ワイルドカードフラグが無効の場合はマスク処理
                $mail_address = str_repeat('*', strlen($mail_address));
            }

            // バウンスタイプとステータスのフォーマット
            $type = '';
            if (isset(config('const.search_bounce.TYPE_LIST')[$data['type']])) {
                $type = config('const.search_bounce.TYPE_LIST')[$data['type']];
            }

            $sub_type = '';
            if (isset(config('const.search_bounce.SUB_TYPE_LIST')[$data['sub_type']])) {
                if ($manage_auth_flag) {
                    // アイコールIPのみ詳細表示
                    $sub_type = config('const.search_bounce.SUB_TYPE_LIST')[$data['sub_type']] . '(' . $data['sub_type'] . ')';
                } else {
                    $sub_type = config('const.search_bounce.SUB_TYPE_LIST')[$data['sub_type']];
                }
            }

            // 送信管理
            $simple_error = '';
            if (isset($data['simple_error_flag'])) {
                $simple_error = $data['simple_error_flag']
                    ? config('const.search_bounce.SIMPLE_ERROR_LIST')[config('const.search_bounce.SIMPLE_ERROR_PAUSE')]
                    : config('const.search_bounce.SIMPLE_ERROR_LIST')[config('const.search_bounce.SIMPLE_ERROR_BLOCK')];
            }

            // アクションボタン生成
            $action = '';
            if (($manage_auth_flag || $bounce_delete_flag) && $bulk_delete_count === 0) {
                $action = '<button class="btn btn-block bg-gradient-danger btn-xs" onclick="getDetail(\'/search_bounce/' . $client_code . '/' . $data['_id'] . '\')">削除</button>';
            } else {
                $action = '<button class="btn btn-block bg-gradient-danger btn-xs" disabled>削除</button>';
            }

            $formatted_data[] = [
                'mail_address' => $mail_address,
                'send_date' => $data['send_date'] ?? '',
                'type' => $type,
                'sub_type' => $sub_type,
                'simple_error' => $simple_error,
                'action' => $action
            ];
        }

        // DataTablesのサーバーサイド処理が期待するJSON形式で返す
        return response()->json([
            'draw' => intval($draw),
            'recordsTotal' => $bounce_data_list->total(),
            'recordsFiltered' => $bounce_data_list->total(),
            'data' => $formatted_data,
            'current_page' => $bounce_data_list->currentPage(),
            'last_page' => $bounce_data_list->lastPage(),
            'bulk_delete_count' => $bulk_delete_count
        ]);
    }
}
