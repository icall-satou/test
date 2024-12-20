<?php

namespace App\Http\Controllers\ReceiveOpt;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReceiveOpt\ReceiveOptRequest;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;
use App\Repositories\filter\UsersRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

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
        $client_code = $request->client_code;   // 顧客コード

        $method = $request->method();

        // 顧客コードデータを取得
        $client_code_data_sel = $this->M_ClientCode_repository->makeClientCodeSel($client_id, config('const.USE_OPTPLUS_COLUMN_NAME'));

        // ミドルウェアでエラーが発生した場合
        // 管理コードチェック・MongoDB接続設定のエラー
        if (session()->has('fatal_error')) {
            // 他顧客のデータを閲覧しようとしている場合はエラートースト
            return view('receive_opt.index')
                ->withErrors(['errors' => '情報の取得に失敗しました。'])
                ->with('opt_data_list', [])
                ->with('mail_address', $mail_address)
                ->with('opt_out_date', $opt_out_date)
                ->with('client_code', $client_code)
                ->with('client_code_data_sel', $client_code_data_sel)
                ->with('search_form_close_flag', $search_form_close_flag);
        }

        // 初回アクセス・ページ移動
        if ($method == self::METHOD_MODE_GET) {
            // 遷移前のURL(リファラー)を取得して、同じページ内での遷移かを判定
            $referer = request()->headers->get('referer');
            // リファラーに'/receive_opt'が含まれていれば同一ページからの遷移と判定
            $is_same_page = $referer && strpos($referer, '/receive_opt') !== false;

            // ページ移動、又は顧客コード変更時
            if (!empty($request->page) || $is_same_page) {
                // セッションから検索条件を取得
                $session = $request->session()->get('receive_opt_search');
                if (!empty($session)) {
                    //検索フォームを折り畳むかのフラグ(trueで畳む)
                    $search_form_close_flag = true;
                    $mail_address = $session['mail_address'];
                    $opt_out_date = $session['opt_out_date'];
                }
                if (empty($request->client_code)) {
                    $client_code = $session['client_code'];
                }
                // 初回アクセス
            } else {
                $request->session()->forget('receive_opt_search');
                // 日時の項目を初期化
                $opt_out_date['from'] = "";
                $opt_out_date['to'] = "";

                // セッションに検索条件を保存
                $request->session()->put('receive_opt_search', [
                    'mail_address' => $mail_address,
                    'opt_out_date' => $opt_out_date,
                    'client_code' => $client_code,
                ]);
            }
        } elseif ($method == self::METHOD_MODE_POST) {
            if ($request->btn_search || $request->display_count) {
                //検索フォームを折り畳むかのフラグ(trueで畳む)
                $search_form_close_flag = true;

                // 「検索」ボタン押下時
                // フォームから検索条件を取得
                $mail_address = $request->mail_address;
                $opt_out_date = $request->opt_out_date;
                $client_code = $request->client_code;

                if (!empty($opt_out_date['from'])) {
                    $opt_out_date['from'] = Carbon::parse($request->opt_out_date['from'])->format('Y-m-d H:i:00');
                }
                if (!empty($opt_out_date['to'])) {
                    $opt_out_date['to'] = Carbon::parse($request->opt_out_date['to'])->format('Y-m-d H:i:59');
                }

                // セッションに検索条件を保存
                $request->session()->put('receive_opt_search', [
                    'mail_address' => $mail_address,
                    'opt_out_date' => $opt_out_date,
                    'client_code' => $client_code,
                ]);
            } elseif ($request->btn_csv) {
                // 「CSV」ボタン押下時
                $session = $request->session()->get('receive_opt_search');
                if (!empty($session)) {
                    $mail_address = $session['mail_address'];
                    $opt_out_date = $session['opt_out_date'];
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
        $where_param = [];
        $where_param['mail_address'] = $mail_address;
        $where_param['opt_out_date'] = $opt_out_date;
        $where_param['client_code'] = $client_code;
        $where_param['sort'] = config('const.receive_opt.OPT_DATA_SORT_SETTING');

        if ($request->btn_csv) {
            // 「CSV出力」ボタン押下時は、現在表示中のデータをCSV出力する
            $csv_data = $this->users_repository->getOptDataBySearchForm(0, $where_param);
            $this->createNowResultCsv($csv_data);
        }

        // 表示件数
        $display_count_array = config('const.DISPLAY_RESULT_COUNT');
        $display_count_id = key($display_count_array); // デフォルトは100件
        $display_count_list = array_map(function ($value) {
            return number_format($value); // 数値をカンマ区切りにする
        }, $display_count_array);

        // セッションから表示件数を取得
        $display_count_id = session()->get('receive_opt_display_count_' . $client_code, $display_count_id);

        // display_countが選択されている場合は上書き
        $display_count_id = $request->input('display_count', $display_count_id);
        $display_count = config('const.DISPLAY_RESULT_COUNT.' . $display_count_id);

        // セッションへの保存
        $request->session()->put('receive_opt_display_count_' . $client_code, $display_count_id);

        // 検索フォームの条件でオプトデータを取得
        $opt_data_list = $this->users_repository->getOptDataBySearchForm($display_count, $where_param);

        return view('receive_opt.index', compact(
            'opt_data_list',
            'mail_address',
            'opt_out_date',
            'client_code_data_sel',
            'client_code',
            'search_form_close_flag',
            'display_count_list',
            'display_count_id'
        ));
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
