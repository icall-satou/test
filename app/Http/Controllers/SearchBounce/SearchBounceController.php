<?php

namespace App\Http\Controllers\SearchBounce;

use App\Http\Controllers\Controller;
use App\Http\Requests\SearchBounce\SearchBounceRequest;
use App\Http\Requests\SearchBounce\DeleteBounceRequest;
use App\Http\Requests\SearchBounce\BulkDeleteBounceRequest;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;
use App\Repositories\filter\BounceUsersRepositoryInterface;
use App\Repositories\filter\SesStatisticsRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Gate;

class SearchBounceController extends Controller
{
    protected $M_ClientCode_repository;
    protected $BounceUsers_repository;
    protected $Ses_statistics_repository;

    const METHOD_MODE_GET = "GET";                  // GET送信
    const METHOD_MODE_POST = "POST";                // POST送信
    const INSTANCE_NAME = "postfix-1";              // postfixのインスタンス名

    public function __construct(
        M_ClientCodeRepositoryInterface $M_ClientCode_repository,
        BounceUsersRepositoryInterface $BounceUsers_repository,
        SesStatisticsRepositoryInterface $Ses_statistics_repository
    ) {
        $this->M_ClientCode_repository = $M_ClientCode_repository;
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
        $client_code = $request->client_code;   // 顧客コード ミドルウェアでチェック済みのw値が入る
        $mail_address = "";                     // メールアドレス
        $send_date = [];                        // バウンス判定日時
        $send_date['from'] = "";
        $send_date['to'] = "";
        $type = "";                             // バウンスタイプ
        $sub_type = "";                         // ステータス
        $simple_error = '';                      // 送信管理
        $where_param = [];                      // 検索条件

        // 顧客コード一覧データを取得
        $client_code_data_sel = $this->M_ClientCode_repository->makeClientCodeSel($client_id, config('const.USE_OPTPLUS_COLUMN_NAME'));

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
                ->with('opt_data_list', [])
                ->with('mail_address', $mail_address)
                ->with('send_date', $send_date)
                ->with('type_list', $type_list)
                ->with('type', $type)
                ->with('sub_type', $sub_type)
                ->with('simple_error', $simple_error)
                ->with('yesterday', $yesterday)
                ->with('now', $now)
                ->with('bounce_rate', $bounce_rate)
                ->with('bounce_data_list', [])
                ->with('bulk_delete_count', 0)
                ->with('client_code', $client_code)
                ->with('client_code_data_sel', $client_code_data_sel)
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

        $method = $request->method();
        // 初回アクセス・ページ移動
        if ($method == self::METHOD_MODE_GET) {
            // 遷移前のURL(リファラー)を取得して、同じページ内での遷移かを判定
            $referer = request()->headers->get('referer');
            // リファラーに'/search_bounce'が含まれていれば同一ページからの遷移と判定
            $is_same_page = $referer && strpos($referer, '/search_bounce') !== false;

            // ページ移動、又は顧客コード変更時
            if (!empty($request->page) || $is_same_page || session('validation_failed')) {
                // セッションから検索条件を取得
                $session = $request->session()->get('search_bounce');
                if (!empty($session)) {
                    //検索フォームを折り畳むかのフラグ(trueで畳む)
                    $search_form_close_flag = true;

                    $mail_address = $session['mail_address'];
                    $send_date = $session['send_date'];
                    $type = $session['type'];
                    $sub_type = $session['sub_type'];
                    $simple_error = $session['simple_error'];
                    if (empty($request->client_code)) {
                        $client_code = $session['client_code'];
                    }
                }
                // 初回アクセス
            } else {
                $request->session()->forget('search_bounce');
                // 日時の項目を初期化
                $send_date['from'] = "";
                $send_date['to'] = "";

                // セッションに検索条件を保存
                $request->session()->put('search_bounce', [
                    'mail_address' => $mail_address,
                    'send_date' => $send_date,
                    'type' => $type,
                    'sub_type' => $sub_type,
                    'client_code' => $client_code,
                    'simple_error' => $simple_error,
                ]);
            }
        } elseif ($method == self::METHOD_MODE_POST) {
            if ($request->btn_search || $request->display_count) {
                // 「検索」ボタン押下時
                //検索フォームを折り畳むかのフラグ(trueで畳む)
                $search_form_close_flag = true;

                // フォームから検索条件を取得
                $mail_address = $request->mail_address;
                $send_date = $request->send_date;
                $type = $request->type;
                $sub_type = $request->sub_type;
                $simple_error = $request->simple_error;

                if (!empty($send_date['from'])) {
                    $send_date['from'] = Carbon::parse($request->send_date['from'])->format('Y-m-d H:i:00');
                }
                if (!empty($send_date['to'])) {
                    $send_date['to'] = Carbon::parse($request->send_date['to'])->format('Y-m-d H:i:59');
                }

                // セッションに検索条件を保存
                $request->session()->put('search_bounce', [
                    'mail_address' => $mail_address,
                    'send_date' => $send_date,
                    'type' => $type,
                    'sub_type' => $sub_type,
                    'client_code' => $client_code,
                    'simple_error' => $simple_error,
                ]);
            } elseif ($request->btn_csv) {
                // 「CSV」ボタン押下時
                $session = $request->session()->get('search_bounce');
                if (!empty($session)) {
                    $mail_address = $session['mail_address'];
                    $send_date = $session['send_date'];
                    $type = $session['type'];
                    $sub_type = $session['sub_type'];
                    $client_code = $session['client_code'];
                    $simple_error = $session['simple_error'];
                }
            }
        }

        // 管理コードが選択された場合
        if (intval($request->clientCodeSelector) === 1) {
            // 検索条件を指定しているかのフラグ
            // ※falseで検索フォームを開いたままにする
            $search_form_close_flag = false;
        }

        // getOptDataBySearchFormに渡す検索フォームの条件
        $where_param['mail_address'] = $mail_address;
        $where_param['send_date'] = $send_date;
        $where_param['type'] = $type;
        $where_param['sub_type'] = $sub_type;
        $where_param['simple_error'] = $simple_error;

        if ($request->btn_csv) {
            // 「CSV出力」ボタン押下時は、現在表示中のデータをCSV出力する
            $csv_data = $this->BounceUsers_repository->getOptBounceDataBySearchForm(0, $client_code, $where_param);
            $this->createNowResultCsv($csv_data);
        }

        // 表示件数
        $display_count_array = config('const.DISPLAY_RESULT_COUNT');
        $display_count_id = key($display_count_array); // デフォルトは100件
        $display_count_list = array_map(function ($value) {
            return number_format($value); // 数値をカンマ区切りにする
        }, $display_count_array);

        // セッションから表示件数を取得
        $display_count_id = session()->get('search_bounce_display_count_' . $client_code, $display_count_id);

        // display_countが選択されている場合は上書き
        $display_count_id = $request->input('display_count', $display_count_id);
        $display_count = config('const.DISPLAY_RESULT_COUNT.' . $display_count_id);

        // セッションへの保存
        $request->session()->put('search_bounce_display_count_' . $client_code, $display_count_id);

        // 検索フォームの条件でバウンスデータを取得
        $bounce_data_list = $this->BounceUsers_repository->getOptBounceDataBySearchForm($display_count, $client_code, $where_param);

        // 一括削除用のデータを作成
        $bulk_delete_data = ['where_param' => $where_param, 'data_count' => $bounce_data_list->total()];

        // 一括削除用のデータ数を取得
        $bulk_delete_count = $this->BounceUsers_repository->getBulkDeleteDataCount($client_code);

        return view('search_bounce.index', compact(
            'bounce_data_list',
            'bulk_delete_data',
            'mail_address',
            'send_date',
            'type',
            'sub_type',
            'type_list',
            'simple_error',
            'client_code',
            'client_code_data_sel',
            'now',
            'yesterday',
            'bounce_rate',
            'bulk_delete_count',
            'search_form_close_flag',
            'display_count_list',
            'display_count_id',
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

        // 顧客コード一覧データを取得
        $client_code_data_sel = $this->M_ClientCode_repository->makeClientCodeSel($client_id);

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

        // 顧客コード一覧データを取得
        $client_code_data_sel = $this->M_ClientCode_repository->makeClientCodeSel($client_id);

        // ミドルウェアでエラーが発生した場合
        // 管理コードチェック・MongoDB接続設定のエラー
        if (session()->has('fatal_error')) {
            return redirect()->back()->withErrors(['errors' => '削除に失敗しました']);
        }

        try {
            // バウンスデータを削除
            $this->BounceUsers_repository->deleteRelationBounceData($client_code, $mail_address);
            return redirect()->route('search_bounce.show', ['client_code' => $client_code])->with('message', '削除しました');
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return redirect()->route('search_bounce.show', ['client_code' => $client_code])->withErrors(['errors' => '削除に失敗しました']);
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
        $bulk_where_data = $request->where_param ?? [];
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

        // メールアドレスを確認
        if (!isset($where_param['mail_address'])) {
            $where_param['mail_address'] = $default;
        }

        // バウンス判定日時を確認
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
            return redirect()->route('search_bounce.show', ['client_code' => $client_code])->with('message', '削除データを保存しました');
        } catch (\Exception $e) {
            return redirect()->route('search_bounce.show', ['client_code' => $client_code])->withErrors(['errors' => $e->getMessage()]);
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
}
