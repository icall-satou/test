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
        $where_param = [];                      // 検索条件

        // ミドルウェアでエラーが発生した場合
        // 管理コードチェック・MongoDB接続設定のエラー
        if (session()->has('fatal_error')) {
            return view('search_complaint.index')
                ->withErrors(['errors' => '情報の取得に失敗しました。'])
                ->with('complaint_data_list', [])
                ->with('mail_address', $mail_address)
                ->with('ins_date', $ins_date)
                ->with('client_code', $client_code)
                ->with('search_form_close_flag', $search_form_close_flag)
                ->with('display_count_list', [])
                ->with('display_count_id', '');
        }

        $method = $request->method();
        // 初回アクセス・ページ移動
        if ($method == self::METHOD_MODE_GET) {
            // ページング・バリデーションエラー・削除完了時・顧客コード変更時
            if (!empty($request->page) || session('validation_failed') || session('deleted') || !empty($request->change_client_code)) {
                // セッションから検索条件を取得
                $session = $request->session()->get('search_complaint');
                if (!empty($session)) {
                    if (empty($request->change_client_code)) {
                        //検索フォームを折り畳むかのフラグ(trueで畳む)
                        $search_form_close_flag = true;
                    }

                    $mail_address = $session['mail_address'];
                    $ins_date = $session['ins_date'];
                }
                // 初回アクセス 又は 管理コード変更時
            } else {
                $request->session()->forget('search_complaint');
                // 検索項目を初期化
                $mail_address = "";
                $ins_date['from'] = "";
                $ins_date['to'] = "";

                // セッションに検索条件を保存
                $request->session()->put('search_complaint', [
                    'mail_address' => $mail_address,
                    'ins_date' => $ins_date,
                ]);
            }
        } elseif ($method == self::METHOD_MODE_POST) {
            if ($request->btn_search || $request->display_count) {
                // 「検索」ボタン押下時
                //検索フォームを折り畳むかのフラグ(trueで畳む)
                $search_form_close_flag = true;

                // フォームから検索条件を取得
                $mail_address = $request->mail_address;
                $ins_date = $request->ins_date;

                if (!empty($ins_date['from'])) {
                    $ins_date['from'] = Carbon::parse($request->ins_date['from'])->format('Y-m-d H:i:00');
                }
                if (!empty($ins_date['to'])) {
                    $ins_date['to'] = Carbon::parse($request->ins_date['to'])->format('Y-m-d H:i:59');
                }

                // セッションに検索条件を保存
                $request->session()->put('search_complaint', [
                    'mail_address' => $mail_address,
                    'ins_date' => $ins_date,
                ]);
            } elseif ($request->btn_csv) {
                // 「CSV」ボタン押下時
                $session = $request->session()->get('search_complaint');
                if (!empty($session)) {
                    $mail_address = $session['mail_address'];
                    $ins_date = $session['ins_date'];
                }
            }
        }

        // getComplaintDataBySearchFormに渡す検索フォームの条件
        $where_param['mail_address'] = $mail_address;
        $where_param['ins_date'] = $ins_date;

        if ($request->btn_csv) {
            // 「CSV出力」ボタン押下時は、現在表示中のデータをCSV出力する
            $csv_data = $this->complaint_users_repository->getComplaintDataBySearchForm(0, $client_code, $where_param);
            $this->createNowResultCsv($csv_data);
        }

        // 表示件数
        $display_count_array = config('const.DISPLAY_RESULT_COUNT');
        $display_count_id = key($display_count_array); // デフォルトは100件
        $display_count_list = array_map(function ($value) {
            return number_format($value); // 数値をカンマ区切りにする
        }, $display_count_array);

        // セッションから表示件数を取得
        $display_count_id = session()->get('search_complaint_display_count_' . $client_code, $display_count_id);

        // display_countが選択されている場合は上書き
        $display_count_id = $request->input('display_count', $display_count_id);
        $display_count = config('const.DISPLAY_RESULT_COUNT.' . $display_count_id);

        // セッションへの保存
        $request->session()->put('search_complaint_display_count_' . $client_code, $display_count_id);

        // 検索フォームの条件で苦情データを取得
        $complaint_data_list = $this->complaint_users_repository->getComplaintDataBySearchForm($display_count, $client_code, $where_param);

        // 一括削除用のデータを作成
        $bulk_delete_data = ['where_param' => $where_param, 'data_count' => $complaint_data_list->total()];

        return view('search_complaint.index', compact(
            'complaint_data_list',
            'mail_address',
            'ins_date',
            'client_code',
            'search_form_close_flag',
            'display_count_list',
            'display_count_id',
            'bulk_delete_data'
        ));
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
        $display_data = $where_param;
        $data_count = $request->data_count ?? 0;
        $default = '全て';

        // 苦情データが存在しない場合
        if (empty($data_count)) {
            return response()->json(['errors' => '削除対象のデータが見つかりませんでした'], 400);
        }

        // メールアドレスを確認
        if (!isset($display_data['mail_address'])) {
            $display_data['mail_address'] = $default;
        }

        // 苦情判定日時を確認
        if (!isset($display_data['ins_date']['from']) && !isset($display_data['ins_date']['to'])) {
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

        // 苦情判定日時を調整
        $where_param['ins_date']['from'] =
            $where_param['ins_date']['from'] ? Carbon::parse($where_param['ins_date']['from'])->format('Y-m-d H:i:s') : null;

        $where_param['ins_date']['to'] =
            $where_param['ins_date']['to'] ? Carbon::parse($where_param['ins_date']['to'])->format('Y-m-d H:i:s') : null;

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
