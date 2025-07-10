<?php

namespace App\Http\Controllers\SearchComplaint;

use App\Http\Controllers\Controller;
use App\Http\Requests\SearchComplaint\SearchComplaintRequest;
use App\Http\Requests\SearchComplaint\DeleteComplaintRequest;
use App\Http\Requests\SearchComplaint\BulkDeleteComplaintRequest;
use App\Repositories\filter\ComplaintUsersRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Gate;

class SearchComplaintController extends Controller
{
    protected $complaint_users_repository;

    const METHOD_MODE_GET = "GET";                  // GET送信
    const METHOD_MODE_POST = "POST";                // POST送信

    public function __construct(
        ComplaintUsersRepositoryInterface $complaint_users_repository
    ) {
        $this->complaint_users_repository = $complaint_users_repository;
    }

    /**
     * 苦情データ検索画面
     *
     * @param SearchComplaintRequest $request
     * @return \Illuminate\View\View
     */
    public function index(SearchComplaintRequest $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;          // 顧客ID

        //検索フォームを折り畳むかのフラグ(trueで畳む)
        $search_form_close_flag = false;

        //検索フォームで入力した条件
        $client_code = $request->client_code;   // 顧客コード ミドルウェアでチェック済みの値が入る
        $mail_address = "";                     // メールアドレス
        $ins_date = [];                         // 苦情判定日時
        $ins_date['from'] = "";
        $ins_date['to'] = "";

        // ミドルウェアでエラーが発生した場合
        // 管理コードチェック・MongoDB接続設定のエラー
        if (session()->has('fatal_error')) {
            return view('search_complaint.index')
                ->withErrors(['errors' => '情報の取得に失敗しました。'])
                ->with('mail_address', $mail_address)
                ->with('ins_date', $ins_date)
                ->with('client_code', $client_code)
                ->with('search_form_close_flag', $search_form_close_flag);
        }

        // セッションキー
        $search_key = 'search_complaint';
        $page_num_key = 'search_complaint_page_num_' . $client_code;
        $sort_column_key = 'sort_column_search_complaint_' . $client_code;
        $sort_order_key = 'sort_order_search_complaint_' . $client_code;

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
            $ins_date = $session['ins_date'];
        }

        // ソート条件
        $sort_column_id = $request->session()->get($sort_column_key, config('const.search_complaint.COMPLAINT_SEARCH_DATA_VIEW_ITEM_SORT.ins_date'));
        $sort_column_name = array_search($sort_column_id, config('const.search_complaint.COMPLAINT_SEARCH_DATA_VIEW_ITEM_SORT'));
        $sort_order = $request->session()->get($sort_order_key, 'desc');

        // getComplaintDataBySearchFormに渡す検索フォームの条件
        $where_param = [];
        $where_param['mail_address'] = $mail_address;
        $where_param['ins_date'] = $ins_date;
        $where_param['sort_column'] = $sort_column_name;
        $where_param['sort_order'] = $sort_order;
        $where_param['client_code'] = $client_code;

        if ($request->btn_csv) {
            // 「CSV出力」ボタン押下時は、現在表示中のデータをCSV出力する
            $csv_data = $this->complaint_users_repository->getComplaintDataBySearchForm(0, $client_code, $where_param);
            $this->createNowResultCsv($csv_data);
        }

        return view('search_complaint.index', compact(
            'mail_address',
            'ins_date',
            'client_code',
            'search_form_close_flag'
        ));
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
        $sort_column_id = config('const.search_complaint.COMPLAINT_SEARCH_DATA_VIEW_ITEM_SORT.ins_date'); // デフォルト：苦情判定日時
        $sort_column_name = 'ins_date'; // デフォルト：ソート対象のカラム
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

        // セッションキー
        $sort_column_key = 'sort_column_search_complaint_' . $client_code;
        $sort_order_key = 'sort_order_search_complaint_' . $client_code;
        $display_count_key = 'search_complaint_display_count_' . $client_code;
        $page_num_key = 'search_complaint_page_num_' . $client_code;

        /**
         * 検索フォームの条件
         */
        $where_param = [];
        $where_param['mail_address'] = $request->input('mail_address', '');
        $where_param['client_code'] = $client_code;

        // 苦情判定日時の処理
        $ins_date = $request->input('ins_date', []);
        $ins_date['from'] = $ins_date['from'] ?? '';
        $ins_date['to'] = $ins_date['to'] ?? '';

        // 日付フォーマット処理
        if (!empty($ins_date['from'])) {
            $ins_date['from'] = Carbon::parse($ins_date['from'])->format('Y-m-d H:i:00');
        }
        if (!empty($ins_date['to'])) {
            $ins_date['to'] = Carbon::parse($ins_date['to'])->format('Y-m-d H:i:59');
        }
        $where_param['ins_date'] = $ins_date;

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

        session()->put('search_complaint', [
            'mail_address' => $where_param['mail_address'],
            'ins_date' => $where_param['ins_date'],
        ]);

        session()->put($display_count_key, $display_count);
        session()->put($page_num_key, $page);

        /**
         * データ取得
         */
        $complaint_data_list = $this->complaint_users_repository->getComplaintDataBySearchForm($display_count, $client_code, $where_param, $page);

        // Ajaxリクエストの場合はJSON形式で返す
        $formatted_data = [];

        foreach ($complaint_data_list as $data) {
            $mail_address = $data['mail_address'];

            // メールアドレスのマスク処理
            if (!$can_opt_view && !$can_opt_wildcard) {
                // 表示権限も無く、ワイルドカードフラグが無効の場合はマスク処理
                $mail_address = str_repeat('*', strlen($mail_address));
            }

            // アクションボタン生成
            $action = '';
            if ($manage_auth_flag) {
                $action = '<button class="btn btn-block bg-gradient-danger btn-xs" onclick="getDetail(\'/search_complaint/' . $client_code . '/' . $data['_id'] . '\')">削除</button>';
            } else {
                $action = '<button class="btn btn-block bg-gradient-danger btn-xs" disabled>削除</button>';
            }

            $formatted_data[] = [
                'mail_address' => $mail_address,
                'ins_date' => $data['ins_date'] ?? '',
                'action' => $action
            ];
        }

        // DataTablesのサーバーサイド処理が期待するJSON形式で返す
        return response()->json([
            'draw' => intval($draw),
            'recordsTotal' => $complaint_data_list->total(),
            'recordsFiltered' => $complaint_data_list->total(),
            'data' => $formatted_data,
            'current_page' => $complaint_data_list->currentPage(),
            'last_page' => $complaint_data_list->lastPage()
        ]);
    }

    /**
     * 苦情データ削除モーダル表示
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

        // 苦情データを取得
        $data = $this->complaint_users_repository->getComplaintDataBySearchForm(0, $client_code, $where_param)->first();

        if (empty($data)) {
            return response()->json(['errors' => '削除対象のデータが見つかりませんでした'], 400);
        }

        return view('search_complaint.modal_delete', compact('client_code', 'data'));
    }

    /**
     * 「complaint_users」から指定のメールアドレスのデータを削除
     *
     * @param DeleteComplaintRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete(DeleteComplaintRequest $request)
    {
        $client_code = $request->client_code;
        $mail_address = $request->mail_address;

        // ミドルウェアでエラーが発生した場合
        // 管理コードチェック・MongoDB接続設定のエラー
        if (session()->has('fatal_error')) {
            return redirect()->back()->withErrors(['errors' => '削除に失敗しました']);
        }

        try {
            // 苦情データを削除
            $this->complaint_users_repository->deleteComplaintData($client_code, $mail_address);
            return $this->redirectWithTabId('search_complaint.index', ['client_code' => $client_code])
                ->with('deleted', true)
                ->with('message', '削除しました');
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return $this->redirectWithTabId('search_complaint.index', ['client_code' => $client_code])
                ->with('deleted', false)
                ->withErrors(['errors' => '削除に失敗しました']);
        }
    }

    /**
     * 苦情データ一括削除モーダル表示
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function modalBulkDelete(Request $request)
    {
        $client_code = $request->client_code;
        $where_param = $request->where_param ?? [];
        $data_count = $request->data_count ?? 0;
        $default = '全て';

        // 苦情データが存在しない場合
        if (empty($data_count)) {
            return response()->json(['errors' => '削除対象のデータが見つかりませんでした'], 400);
        }

        // jsonで送信されているため、キーが[from]や[to]となっている
        if (isset($where_param['ins_date[from]'])) {
            $where_param['ins_date']['from'] = $where_param['ins_date[from]'];
        } else {
            $where_param['ins_date']['from'] = null;
        }

        if (isset($where_param['ins_date[to]'])) {
            $where_param['ins_date']['to'] = $where_param['ins_date[to]'];
        } else {
            $where_param['ins_date']['to'] = null;
        }

        // 表示用データ
        $display_data = $where_param;

        // メールアドレスを確認
        if (!isset($where_param['mail_address'])) {
            $display_data['mail_address'] = $default;
        }

        // 苦情判定日時を確認
        if (!isset($where_param['ins_date']['from']) && !isset($where_param['ins_date']['to'])) {
            $display_data['ins_date'] = $default;
        }

        return view('search_complaint.modal_bulk_delete', compact(
            'client_code',
            'where_param',
            'display_data',
            'data_count'
        ));
    }

    /**
     * 苦情データ一括削除
     *
     * @param BulkDeleteComplaintRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function bulkDelete(BulkDeleteComplaintRequest $request)
    {
        $client_code = $request->client_code;
        $where_param = $request->where_param;

        // ミドルウェアでエラーが発生した場合
        // 管理コードチェック・MongoDB接続設定のエラー
        if (session()->has('fatal_error')) {
            return redirect()->back()->withErrors(['errors' => '削除に失敗しました']);
        }

        // 日付パラメータの処理とフォーマット
        $ins_date = $where_param['ins_date'] ?? [];
        $ins_date['from'] = $ins_date['from'] ?? '';
        $ins_date['to'] = $ins_date['to'] ?? '';

        if (!empty($ins_date['from'])) {
            $ins_date['from'] = Carbon::parse($ins_date['from'])->format('Y-m-d H:i:00');
        }
        if (!empty($ins_date['to'])) {
            $ins_date['to'] = Carbon::parse($ins_date['to'])->format('Y-m-d H:i:59');
        }

        // 検索条件を更新
        $where_param['ins_date'] = $ins_date;

        try {
            // 検索条件に一致するデータを一括削除
            $deleted_count = $this->complaint_users_repository->bulkDeleteComplaintData($client_code, $where_param);
            return $this->redirectWithTabId('search_complaint.index', ['client_code' => $client_code])
                ->with('message', $deleted_count . '件のデータを削除しました');
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return $this->redirectWithTabId('search_complaint.index', ['client_code' => $client_code])
                ->withErrors(['errors' => '削除に失敗しました']);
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
        $header = config('const.search_complaint.COMPLAINT_SEARCH_DATA_VIEW_ITEM');
        fputcsv($fp, $header, ',', '"');

        // CSV中身
        foreach ($data as $value) {
            // CSVファイルの中身を設定
            $csv_data = array(
                $value["mail_address"], // メールアドレス
                $value["ins_date"],     // 苦情判定日時
            );
            fputcsv($fp, $csv_data, ',', '"');
        }
        fclose($fp);
        exit;
    }
}
