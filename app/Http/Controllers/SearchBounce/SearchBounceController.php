<?php

namespace App\Http\Controllers\SearchBounce;

use App\Http\Controllers\Controller;
use App\Http\Requests\SearchBounce\SearchBounceRequest;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;
use App\Repositories\filter\BounceUsersRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Repositories\filter\SesStatisticsRepositoryInterface;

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

    public function index(SearchBounceRequest $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;          // 顧客ID

        //検索フォームで入力した条件
        $client_code = $request->client_code;   // 顧客コード
        $mail_address = "";                     // メールアドレス
        $send_date = [];                        // バウンス判定日時
        $type = "";                             // バウンスタイプ
        $sub_type = "";                         // ステータス

        // 顧客コード一覧データを取得
        $client_code_data_sel = $this->M_ClientCode_repository->makeClientCodeSel($client_id, config('const.USE_OPTPLUS_COLUMN_NAME'));
        if (!$client_code) {
            // アクセス時で顧客コードのプルダウンの選択がされていない場合、初めの選択肢を顧客コードの値として使用
            reset($client_code_data_sel);
            $client_code = key($client_code_data_sel);
        } elseif (!in_array($client_code, array_keys($client_code_data_sel))) {
            // 他顧客のデータを閲覧しようとしている場合は403ページにリダイレクト
            abort(403);
        }

        // SESの統計に関する情報
        $now = Carbon::now();
        $yesterday = Carbon::now()->subDay();
        $send_count = 0;   // 送信数
        $bounce_count = 0; // バウンス数
        $bounce_rate = "0.00";  // バウンス率
        $decimal_point = 2; // 小数点以下の桁数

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
            // ページ移動、又は顧客コード変更時
            if (!empty($request->page) || !empty($request->client_code)) {
                // セッションから検索条件を取得
                $session = $request->session()->get('search_bounce');
                if (!empty($session)) {
                    $mail_address = $session['mail_address'];
                    $send_date = $session['send_date'];
                    $type = $session['type'];
                    $sub_type = $session['sub_type'];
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
                ]);
            }
        } elseif ($method == self::METHOD_MODE_POST) {
            if ($request->btn_search) {
                // 「検索」ボタン押下時
                // フォームから検索条件を取得
                $mail_address = $request->mail_address;
                $send_date = $request->send_date;
                $type = $request->type;
                $sub_type = $request->sub_type;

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
                }
            }
        }

        // getOptDataBySearchFormに渡す検索フォームの条件
        $where_param = [];
        $where_param['mail_address'] = $mail_address;
        $where_param['send_date'] = $send_date;
        $where_param['type'] = $type;
        $where_param['sub_type'] = $sub_type;

        if ($request->btn_csv) {
            // 「CSV出力」ボタン押下時は、現在表示中のデータをCSV出力する
            $csv_data = $this->BounceUsers_repository->getOptBounceDataBySearchForm(0, $client_code, $where_param);
            $this->createNowResultCsv($csv_data);
        }
        // 検索フォームの条件でバウンスデータを取得
        $bounce_data_list = $this->BounceUsers_repository->getOptBounceDataBySearchForm(config('const.search_bounce.GET_LIST_LIMIT_CNT'), $client_code, $where_param);
        // バウンスタイプ一覧リストに「全て」を追加してテンプレートにアサイン
        $type_list = collect(config('const.search_bounce.TYPE_LIST'))->prepend('全て', '');

        return view('search_bounce.index', compact(
            'bounce_data_list',
            'mail_address',
            'send_date',
            'type',
            'sub_type',
            'type_list',
            'client_code',
            'client_code_data_sel',
            'now',
            'yesterday',
            'bounce_rate',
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
        $header = config('const.search_bounce.BOUNCE_SEARCH_DATA_VIEW_ITEM');
        fputcsv($fp, $header, ',', '"');

        // CSV中身
        foreach ($data as $value) {
            $type = "";         // バウンスタイプ
            $sub_type = "";     // ステータス
            if (isset(config('const.search_bounce.TYPE_LIST')[$value["type"]])) {
                $type = config('const.search_bounce.TYPE_LIST')[$value["type"]];
            }
            if (isset(config('const.search_bounce.SUB_TYPE_LIST')[$value["sub_type"]])) {
                $sub_type = config('const.search_bounce.SUB_TYPE_LIST')[$value["sub_type"]];
            }

            // CSVファイルの中身を設定
            $csv_data = array(
                $value["mail_address"], // メールアドレス
                $value["send_date"],    // バウンス判定日時
                $type,                  // バウンスタイプ
                $sub_type               // ステータス
            );
            fputcsv($fp, $csv_data, ',', '"');
        }
        fclose($fp);
        exit;
    }
}
