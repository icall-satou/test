<?php

namespace App\Http\Controllers\TopPage;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Repositories\iPAX_Client_Manage\Announcement\D_AnnouncementRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Announcement\D_EmergencyAnnouncementRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Announcement\D_ClientAnnouncementRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;
use App\Repositories\filter\SendCountRepositoryInterface;
use App\Repositories\iPAX_SELECT\L_TotalMailDailyRepositoryInterface;
use App\Libs\CommonCheckUseProductsClass;
use App\Libs\CommonUtil;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Gate;

class TopPageController extends Controller
{
    protected $emergency_announcement_repository;
    protected $client_announcement_repository;
    protected $announcement_repository;
    protected $M_ClientCode_repository;
    protected $SendCount_repository;
    protected $L_TotalMailDaily_repository;

    public function __construct(
        D_EmergencyAnnouncementRepositoryInterface $emergency_announcement_repository,
        D_ClientAnnouncementRepositoryInterface $client_announcement_repository,
        D_AnnouncementRepositoryInterface $announcement_repository,
        M_ClientCodeRepositoryInterface $M_ClientCode_repository,
        SendCountRepositoryInterface $SendCountRepository,
        L_TotalMailDailyRepositoryInterface $L_TotalMailDaily_repository
    ) {
        $this->emergency_announcement_repository = $emergency_announcement_repository;
        $this->client_announcement_repository = $client_announcement_repository;
        $this->announcement_repository = $announcement_repository;
        $this->M_ClientCode_repository = $M_ClientCode_repository;
        $this->SendCount_repository = $SendCountRepository;
        $this->L_TotalMailDaily_repository = $L_TotalMailDaily_repository;
    }

    /**
     * プラス管理画面アクセス時の処理
     * 顧客の商材契約状況に応じてTOP画面を設定します
     * 契約中の商材で、左メニューの一番上に表示されている商材ページがTOPになります
     *
     * @return void
     */
    public function index(Request $request)
    {
        $client_id = Auth::user()->client_id;  // 顧客ID
        $emergency_date = [];   // 緊急お知らせの日付
        $client_date = [];      // 管理者通知の日付
        $announce_date = [];    // お知らせの日付

        // 緊急お知らせを取得
        $emergency_data = $this->emergency_announcement_repository->get($client_id);
        foreach ($emergency_data as $key => $item) {
            // 改行を<br>タグに変換
            $item->message = nl2br($item->message);
            $emergency_date[$key]['ins_date'] = $item['ins_date']->format('Y/m/d');
        }

        // 管理者通知を取得
        $client_data = $this->client_announcement_repository->get($client_id);
        foreach ($client_data as $key => $item) {
            // 改行を<br>タグに変換
            $item->message = nl2br($item->message);
            $client_date[$key]['ins_date'] = $item['ins_date']->format('Y/m/d');
        }

        // お知らせを取得
        $announcement_data = $this->announcement_repository->all();
        foreach ($announcement_data as $key => $item) {
            // 改行を<br>タグに変換
            $item->message = nl2br($item->message);
            $announce_date[$key]['ins_date'] = $item['ins_date']->format('Y/m/d');
        }


        /**
         * グラフ表示用データ取得
         */
        $client_code = $request->client_code;       // 顧客コード
        $carrier_collection = collect(config('const.CARRIER_LIST'));  // キャリアリストのコレクション

        try {
            // 顧客コード一覧データを取得
            $client_code_data_sel = $this->M_ClientCode_repository->makeClientCodeSel($client_id);

            if (isset($client_code_data_sel) && count($client_code_data_sel) === 1) {
                // 管理コードが1つなら、管理コード保持処理やタブ別管理処理を無視
                $client_code = array_key_first($client_code_data_sel);
            } else {
                // 管理コードのチェック
                $client_code = CommonUtil::checkClientCode($client_code, $client_code_data_sel, $client_id, $request);
            }
        } catch (\Exception $e) {
            // 他顧客のデータを閲覧しようとしている場合
            //abort(403);
        }

        // 使用する商材に応じて追加 check+は除く
        // 顧客コードごとに商材の使用状況を取得し、グラフを表示する
        // opt+
        $opt_code_flag = CommonCheckUseProductsClass::checkUseProductsByClientCode($client_id, $client_code, config('const.USE_OPTPLUS_COLUMN_NAME'));

        // 日別の場合
        $now = Carbon::now();
        $week_ago = $now->copy()->subWeek()->addDay(); // コピーしないと$nowの値が変わってしまう
        $month = $now->copy()->format('Ym01');
        $start_of_heading = 1;
        $end_of_heading = $now->copy()->endOfMonth()->format('d');

        // 日別の場合、日別着弾集計データを取得
        $data = $this->L_TotalMailDaily_repository->getTotalMailDailyBetween($week_ago, $now, $client_code);
        $total_data = [];

        foreach ($data as $value) {
            if (in_array($value['carrier'], config('const.CARRIER_LIST'))) {
                $total_receive = $value['total_receive']; // 着弾数 迷惑メールを含む

                // 時間帯ごとにキャリアの集計データを格納
                if (empty($total_data[$value['tally_date']][$value['carrier']])) {
                    $total_data[$value['tally_date']][$value['carrier']]['total_send'] = $value['total_send'];
                    $total_data[$value['tally_date']][$value['carrier']]['total_receive'] = $total_receive;
                } else {
                    $total_data[$value['tally_date']][$value['carrier']]['total_send'] += $value['total_send'];
                    $total_data[$value['tally_date']][$value['carrier']]['total_receive'] += $total_receive;
                }
            }
        }

        $digit_under_decimal = 1;   // 送信成功成功率の小数点以下桁数
        $result_total_data = [];    // CHECK+：各キャリア着弾率（1週間）集計データ

        // データが無い部分には0を入れて表示
        foreach ($total_data as $tally_date => $data) {
            foreach (config('const.CARRIER_LIST') as $carrier) {
                if (empty($data[$carrier])) {
                    $result_total_data[$tally_date][$carrier] = [
                        "total_receive" => 0,
                        "total_send" => 0,
                        "send_success_rate" => 0.0,
                    ];
                } else {
                    // 送信率の計算で分母が0にならないように確認
                    if ($data[$carrier]['total_send']) {
                        $send_success_rate = $data[$carrier]['total_receive'] / $data[$carrier]['total_send'] * 100;
                        $result_total_data[$tally_date][$carrier]['send_success_rate'] = round($send_success_rate, $digit_under_decimal);
                    } else {
                        $result_total_data[$tally_date][$carrier]['send_success_rate'] = 0.0;
                    }
                }
            }
        }

        // データが全て無い場合は0を入れて表示
        if (!$result_total_data) {
            // 一週間前から今日までの期間を生成
            $period = CarbonPeriod::create($week_ago, $now);

            // 期間内の各日付に対して処理を行う
            foreach ($period as $date) {
                $tally_date = $date->format('Y-m-d');
                foreach (config('const.CARRIER_LIST') as $carrier) {
                    $result_total_data[$tally_date][$carrier] = [
                        "total_receive" => 0,
                        "total_send" => 0,
                        "send_success_rate" => 0.0,
                    ];
                }
            }
        }

        $aggregate_data = [];  // OPT+：デイリー送信数（1ヶ月）集計データ

        if (Gate::allows('usage_opt')) {
            // アカウントがopt+と契約している場合
            if ($opt_code_flag) {
                // 指定の顧客コードがopt+と契約している場合
                $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
                if (config('database.connections.' . $db_connection_name)) {
                    // MongoDBの接続設定がある場合
                    // 日別の通常回線の送信数を取得
                    $normal_send_data_result = $this->SendCount_repository->getDailyCarrierCount($month, $client_id, $client_code, config('const.receive_total_opt.VIP_SEND_TYPE.NORMAL'));

                    // 日別の専用回線の送信数を取得
                    $ses_send_data_result = $this->SendCount_repository->getDailyCarrierCount($month, $client_id, $client_code, config('const.receive_total_opt.VIP_SEND_TYPE.VIP'));

                    for ($time = $start_of_heading; $time <= $end_of_heading; $time++) {
                        // 各時間帯のキャリアごとの送信数データ
                        foreach ($carrier_collection as $carrier) {
                            $aggregate_data[$time][$carrier] = ($normal_send_data_result[$time][$carrier] ?? 0) + ($ses_send_data_result[$time][$carrier] ?? 0);
                        }
                    }
                }
            }
        }

        $now = $now->format('Y-m-d');
        $week_ago = $week_ago->format('Y-m-d');

        // client_code_data_selはナビゲーションバーで表示するため必要
        return view('dashboard', compact(
            'emergency_data',
            'client_data',
            'announcement_data',
            'emergency_date',
            'client_date',
            'announce_date',
            'client_code_data_sel',
            'client_code',
            'opt_code_flag',
            'result_total_data',
            'aggregate_data',
            'now',
            'week_ago',
            'start_of_heading',
            'end_of_heading'
        ));
    }
}
