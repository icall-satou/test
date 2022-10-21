<?php

namespace App\Http\Controllers\ReceiveOpt;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReceiveOpt\ReceiveOptRequest;
use App\Repositories\filter\UsersRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class IndexOptController extends Controller
{
    protected $M_Client_repository;
    protected $L_ReplaceDomain_repository;
    protected $users_repository;

    const METHOD_MODE_GET = "GET";                  // GET送信
    const METHOD_MODE_POST = "POST";                // POST送信
    const BUTTON_NAME_SEARCH = "btn_search";        // 検索ボタンのname
    const BUTTON_NAME_CSV = "btn_csv";              // CSV出力ボタンのname
    const OPT_STATUS_IN = "1";                      // オプトステータス：オプトイン
    const OPT_STATUS_OUT = "2";                     // オプトステータス：オプトアウト
    const OPT_STATUS_EITHER_NO = "3";               // オプトステータス：初期

    public function __construct(UsersRepositoryInterface $users_repository)
    {
        $this->users_repository = $users_repository;
    }

    public function index(ReceiveOptRequest $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;      // 顧客ID

        //検索フォームで入力した条件
        $mail_address = "";                 // メールアドレス
        $from_domain = "";                  // FROMドメイン
        $opt_status = "";                   // オプトステータス
        $opt_status_change_date = [];       // オプト変更日時
        $opt_in_date = [];                  // オプトイン時間
        $opt_out_date = [];                 // オプトアウト時間

        $method = $request->method();
        // 初回アクセス・ページ移動
        if ($method == self::METHOD_MODE_GET) {
            // ページ移動
            if (!empty($request->page)) {
                // セッションから検索条件を取得
                $session = $request->session()->get('receive_opt_search');
                if (!empty($session)) {
                    $mail_address = $session['mail_address'];
                    $from_domain = $session['from_domain'];
                    $opt_status = $session['opt_status'];
                    $opt_status_change_date = $session['opt_status_change_date'];
                    $opt_in_date = $session['opt_in_date'];
                    $opt_out_date = $session['opt_out_date'];
                }
            // 初回アクセス
            } else {
                $request->session()->forget('receive_opt_search');
                // 日時の項目を初期化
                $opt_status_change_date['from'] = "";
                $opt_status_change_date['to'] = "";
                $opt_in_date['from'] = "";
                $opt_in_date['to'] = "";
                $opt_out_date['from'] = "";
                $opt_out_date['to'] = "";

                // セッションに検索条件を保存
                $request ->session()->put('receive_opt_search', [
                    'mail_address' => $mail_address,
                    'from_domain' => $from_domain,
                    'opt_status' => $opt_status,
                    'opt_status_change_date' => $opt_status_change_date,
                    'opt_in_date' => $opt_in_date,
                    'opt_out_date' => $opt_out_date,
                ]);
            }
        // 検索
        } elseif ($method == self::METHOD_MODE_POST) {
            if ($request->btn_search) {
                // 「検索」ボタン押下時
                // フォームから検索条件を取得
                $mail_address = $request->mail_address;
                $from_domain = $request->from_domain;
                $opt_status = $request->opt_status;
                $opt_status_change_date = $request->opt_status_change_date;
                $opt_in_date = $request->opt_in_date;
                $opt_out_date = $request->opt_out_date;


                if (!empty($opt_status_change_date['from'])) {
                    $opt_status_change_date['from'] = Carbon::parse($request->opt_status_change_date['from'])->format('Y-m-d H:i:00');
                }
                if (!empty($opt_status_change_date['to'])) {
                    $opt_status_change_date['to'] = Carbon::parse($request->opt_status_change_date['to'])->format('Y-m-d H:i:59');
                }

                if (!empty($opt_in_date['from'])) {
                    $opt_in_date['from'] = Carbon::parse($request->opt_in_date['from'])->format('Y-m-d H:i:00');
                }
                if (!empty($opt_in_date['to'])) {
                    $opt_in_date['to'] = Carbon::parse($request->opt_in_date['to'])->format('Y-m-d H:i:59');
                }

                if (!empty($opt_out_date['from'])) {
                    $opt_out_date['from'] = Carbon::parse($request->opt_out_date['from'])->format('Y-m-d H:i:00');
                }
                if (!empty($opt_out_date['to'])) {
                    $opt_out_date['to'] = Carbon::parse($request->opt_out_date['to'])->format('Y-m-d H:i:59');
                }

                // セッションに検索条件を保存
                $request ->session()->put('receive_opt_search', [
                    'mail_address' => $mail_address,
                    'from_domain' => $from_domain,
                    'opt_status' => $opt_status,
                    'opt_status_change_date' => $opt_status_change_date,
                    'opt_in_date' => $opt_in_date,
                    'opt_out_date' => $opt_out_date,
                ]);
            } elseif ($request->btn_csv) {
                // 「CSV」ボタン押下時
                $session = $request->session()->get('receive_opt_search');
                if (!empty($session)) {
                    $mail_address = $session['mail_address'];
                    $from_domain = $session['from_domain'];
                    $opt_status = $session['opt_status'];
                    $opt_status_change_date = $session['opt_status_change_date'];
                    $opt_in_date = $session['opt_in_date'];
                    $opt_out_date = $session['opt_out_date'];
                }
            }
        }

        // getOptDataBySearchFormに渡す検索フォームの条件
        $where_param = [];
        $where_param['mail_address'] = $mail_address;
        $where_param['from_domain'] = $from_domain;
        $where_param['opt_status'] = $opt_status;
        $where_param['opt_status_change_date'] = $opt_status_change_date;
        $where_param['opt_in_date'] = $opt_in_date;
        $where_param['opt_out_date'] = $opt_out_date;

        if ($request->btn_csv) {
            // 「CSV出力」ボタン押下時は、現在表示中のデータをCSV出力する
            $csv_data = $this->users_repository->getOptDataBySearchForm(0, $where_param);
            $this->createNowResultCsv($csv_data);
        }
        // 検索フォームの条件でオプトデータを取得
        $opt_data_list = $this->users_repository->getOptDataBySearchForm(config('const.receive_opt.GET_LIST_LIMIT_CNT'), $where_param);

        return view('receive_opt.index', compact('opt_data_list', 'mail_address', 'from_domain', 'opt_status', 'opt_status_change_date', 'opt_in_date', 'opt_out_date'));
    }

    /**
     * CSVファイル生成処理
     *
     * @param   array   $data   CSVファイルに出力するデータ
     * @return  void
     */
    public function createNowResultCsv($data)
    {
        // CSVファイル生成
        $fp = fopen('php://output', 'w');
        stream_filter_append($fp, 'convert.iconv.UTF-8/CP932//TRANSLIT', STREAM_FILTER_WRITE);

        // CSVファイル名
        $now_date = Carbon::now()->format('YmdHis');
        $filename = $now_date.".csv";

        // CSVヘッダー書き込み
        $header = config('const.receive_opt.OPT_SEARCH_DATA_VIEW_ITEM');
        fputcsv($fp, $header, ',', '"');

        // CSV中身
        foreach ($data as $value) {
            // オプトステータス
            $opt_status = config("const.receive_opt.OPT_STATUS_LIST.".self::OPT_STATUS_EITHER_NO);
            // オプト変更日時
            $opt_status_change_date = $value->opt_status_change_date;
            if ($value->opt_in_flag) {
                $opt_status = config("const.receive_opt.OPT_STATUS_LIST.".self::OPT_STATUS_IN);
            } elseif ($value->opt_out_flag) {
                $opt_status = config("const.receive_opt.OPT_STATUS_LIST.".self::OPT_STATUS_OUT);
            } else {
                // オプトインでもアウトでも無い場合のオプト変更日時はレコードinsert日時とする
                $opt_status_change_date = $value->ins_date;
            }

            // CSVファイルの中身を設定
            $csv_data = array(
                $value->mail_address,       // メールアドレス
                $value->from_domain,        // FROMドメイン
                $opt_status,                // オプトステータス
                $opt_status_change_date,    // オプト変更日時
                $value->opt_in_date,        // オプトイン時間
                $value->opt_out_date        // オプトアウト時間
            );

            fputcsv($fp, $csv_data, ',', '"');
        }
        fclose($fp);

        header('Content-Type: application/octet-stream');
        header("Content-Disposition: attachment; filename=$filename");
        header('Content-Transfer-Encoding: binary');
        exit;
    }
}
