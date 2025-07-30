<?php

namespace App\Http\Controllers\BounceRateTotal;

use App\Http\Controllers\Controller;
use App\Http\Requests\BounceRateTotal\BounceRateTotalRequest;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;
use App\Repositories\filter\SendCountRepository;
use App\Repositories\filter\SesCarrierPermanentBouncesRepositoryInterface;
use App\Repositories\filter\TransferSendSettingRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BounceRateTotalController extends Controller
{
    protected $M_ClientCode_repository;
    protected $SendCount_repository;
    protected $SesCarrierPermanentBounces_repository;
    protected $TransferSendSetting_repository;

    const SEARCH_TYPE_BY_TIME = "by_time";          // 時間別指定検索
    const SEARCH_TYPE_DAILY = "daily";              // 日別指定検索
    const START_TIME = 0;                           // 時刻の始まりの値(時)
    const END_TIME = 23;                            // 時刻の終わりの値(時)

    public function __construct(
        M_ClientCodeRepositoryInterface $M_ClientCode_repository,
        SendCountRepository $SendCountRepository,
        SesCarrierPermanentBouncesRepositoryInterface $SesCarrierPermanentBounces_repository,
        TransferSendSettingRepositoryInterface $TransferSendSetting_repository
    ) {
        $this->M_ClientCode_repository = $M_ClientCode_repository;
        $this->SendCount_repository = $SendCountRepository;
        $this->SesCarrierPermanentBounces_repository = $SesCarrierPermanentBounces_repository;
        $this->TransferSendSetting_repository = $TransferSendSetting_repository;
    }

    /**
     * 「バウンス率集計」画面アクセス、検索時処理
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // 集計取得処理で各送信数やバウンス数、表示データを格納する配列
        $carrier_collection = collect(config('const.CARRIER_LIST'));  // キャリアリストのコレクション
        $aggregate_data = [];               // 時間帯/キャリアごとの集計データ（バウンス率）
        $time_total_data = [];              // 時間や日別のバウンス率の合計データ
        $carrier_total_data = [];           // キャリアごとのバウンス率の合計データ
        $all_total_data = 0;                // 全体のバウンス率
        $total_daily_bounce_data = [];      // 直近24時間のキャリア別バウンス数
        $total_daily_send = 0;              // 直近24時間の送信数
        $daily_bounce_rate = [];            // 直近24時間のバウンス率
        $carrier_transfer_settings = [];    // キャリア別の転送設定状態

        // バウンス率集計画面で使用する値
        $display_date = "";                 // バウンス率集計画面の、検索フォーム下に表示する検索日
        $next_result_date = "";             // 「1日後」・「来月」ボタンの検索で使用する検索日
        $previous_result_date = "";         // 「1日前」・「先月」ボタンの検索で使用する検索日
        $start_of_heading = null;           // 一番左端の列の始まりの値（0時、または月初）
        $end_of_heading = null;             // 一番左端の列の終わりの値（23時、または月末）

        // 集計取得処理で使用する値
        $exec_search_date = "";             // 集計データ取得で使用する検索日

        $user = Auth::user();
        $client_id = $user->client_id;              // 顧客id
        $search_type = self::SEARCH_TYPE_BY_TIME;   // 検索タイプ(デフォルトで時間別を指定する)
        $search_date = "";                          // 検索日
        $client_code = $request->client_code;       // 顧客コード

        // 顧客コード一覧データを取得
        $client_code_data_sel = $this->M_ClientCode_repository->makeClientCodeSel($client_id, config('const.USE_OPTPLUS_COLUMN_NAME'));

        // ミドルウェアでエラーが発生した場合
        // 管理コードチェック・MongoDB接続設定のエラー
        if (session()->has('fatal_error')) {
            // 直近24時間カード用の時刻ラベル
            $now_date_label = Carbon::now()->format('Y-m-d H:i:s');
            $before_date_label = Carbon::now()->subDay()->format('Y-m-d H:i:s');

            // 他顧客のデータを閲覧しようとしている場合はエラートースト
            return view('bounce_rate_total.index')
                ->withErrors(['errors' => '情報の取得に失敗しました。'])
                ->with('search_type', self::SEARCH_TYPE_BY_TIME)
                ->with('search_date', Carbon::now()->format('Y-m-d'))
                ->with('display_date', Carbon::now()->format('Y年m月j日'))
                ->with('aggregate_data', [])
                ->with('time_total_data', [])
                ->with('carrier_total_data', [])
                ->with('all_total_data', 0)
                ->with('daily_bounce_rate', [])
                ->with('carrier_transfer_settings', [])
                ->with('start_of_heading', self::START_TIME)
                ->with('end_of_heading', self::END_TIME)
                ->with('now_date_label', $now_date_label)
                ->with('before_date_label', $before_date_label)
                ->with('client_code_data_sel', $client_code_data_sel)
                ->with('client_code', $client_code);
        }

        $method = $request->method();
        // 初回アクセス・ページ移動
        if ($method == "GET") {
            // ボタンで条件を変更して集計結果を確認
            if (!empty($request->search_type)) {
                // セッションから検索条件を取得
                $session = $request->session()->get('bounce_rate_total_search');
                if (!empty($session)) {
                    // セッションから検索条件を復元
                }

                // クエリパラメータの値を取得
                $search_type = $request->search_type;
                $search_date = $request->search_date;

                // セッションに検索条件を保存
                $request->session()->put('bounce_rate_total_search', [
                    'search_type' => $search_type,
                    'search_date' => $search_date,
                ]);
            } elseif (!empty($request->change_client_code)) {
                // 顧客コードを変更した場合、セッションから検索条件を取得
                $session = $request->session()->get('bounce_rate_total_search');
                if (!empty($session)) {
                    $search_type = $session['search_type'];
                    $search_date = $session['search_date'];
                }
            } else {
                // 初回アクセス
                $request->session()->forget('bounce_rate_total_search');

                // セッションに検索条件を保存
                $request->session()->put('bounce_rate_total_search', [
                    'search_type' => $search_type,
                    'search_date' => $search_date,
                ]);
            }
            // 検索
        } elseif ($method == "POST") {
            // フォームから検索条件を取得
            $search_type = $request->search_type;               // 検索タイプ
            $search_date = $request->search_date;               // 検索日

            // セッションに検索条件を保存
            $request->session()->put('bounce_rate_total_search', [
                'search_type' => $search_type,
                'search_date' => $search_date,
            ]);
        }

        // 検索日の指定が無い場合、今日の日付を検索条件にしてデータを表示する
        $now_date = Carbon::now();
        if (!$search_date) {
            $search_date = $now_date;
        }

        // 直近24時間のバウンス率を計算
        $total_daily_bounce_data = $this->SesCarrierPermanentBounces_repository->aggregateDailyBounceData($client_id, $client_code);
        $total_daily_send_data = $this->SendCount_repository->aggregateDailySendData($client_id, $client_code, config('const.receive_total_opt.VIP_SEND_TYPE.VIP')); // 専用回線を対象

        // キャリアごとの直近24時間のバウンス率を計算
        $daily_bounce_rate = $this->calculateBounceRate($total_daily_send_data, $total_daily_bounce_data);

        // キャリア別の転送設定状態を取得
        $transfer_settings = $this->TransferSendSetting_repository->getCarrierTransferSettings($client_code);

        // コントローラー側でキャリアをキーにした連想配列へ整形（パフォーマンス向上）
        $transfer_settings_by_carrier = collect($transfer_settings)
            ->map(function ($item) {
                return (array) $item; // stdClass → array
            })
            ->keyBy('carrier')
            ->toArray();

        // 転送設定データをキャリア別に整理
        $carrier_transfer_settings = [];
        $now = Carbon::now();

        foreach (config('const.CARRIER_LIST') as $carrier) {
            $carrier_setting = $transfer_settings_by_carrier[$carrier] ?? null;

            if ($carrier_setting) {
                // 転送停止ボタンが有効かどうかの判定
                // transfer_send_end_dateが存在し、現在時刻以上の場合に有効
                $is_active = false;
                if ($carrier_setting['transfer_flag'] && $carrier_setting['transfer_send_end_date']) {
                    try {
                        $is_active = Carbon::parse($carrier_setting['transfer_send_end_date'])->gte($now);
                    } catch (\Exception $e) {
                        // 日付パース失敗時は無効扱い
                        $is_active = false;
                    }
                }

                $carrier_transfer_settings[$carrier] = [
                    'transfer_flag' => $carrier_setting['transfer_flag'],
                    'transfer_send_end_date' => $carrier_setting['transfer_send_end_date'],
                    'is_active' => $is_active
                ];
            } else {
                $carrier_transfer_settings[$carrier] = [
                    'transfer_flag' => false,
                    'transfer_send_end_date' => null,
                    'is_active' => false
                ];
            }
        }

        // 以下、検索タイプ（時間別 or 日別）に応じて表示データを取得
        if ($search_type === self::SEARCH_TYPE_BY_TIME) {
            // 時間別の場合
            $display_date = Carbon::parse($search_date)->format('Y年m月j日');
            $now_date = Carbon::parse($now_date)->format('Y-m-d');
            $next_result_date = Carbon::parse($search_date)->addDay()->format('Y-m-d');
            $previous_result_date = Carbon::parse($search_date)->subDay()->format('Y-m-d');
            $exec_search_date = Carbon::parse($search_date)->format('Ymd');
            $start_of_heading = self::START_TIME;
            $end_of_heading = self::END_TIME;

            // 時間別の送信数とバウンス数を取得（専用回線のみ対象）
            $send_data_result = $this->SendCount_repository->getHourlyCarrierCount($exec_search_date, $client_id, $client_code, config('const.receive_total_opt.VIP_SEND_TYPE.VIP'));
            $bounce_data_result = $this->SesCarrierPermanentBounces_repository->getHourlyBounceCount($search_date, $client_id, $client_code);
        } else {
            // 日別の場合
            $display_date = Carbon::parse($search_date)->format('Y年m月');
            $now_date = Carbon::parse($now_date)->format('Y-m');
            $next_result_date = Carbon::parse($search_date)->addMonth()->format('Y-m');
            $previous_result_date = Carbon::parse($search_date)->subMonth()->format('Y-m');
            $exec_search_date = Carbon::parse($search_date)->format('Ym01');
            $start_of_heading = 1;
            $end_of_heading = Carbon::parse($search_date)->endOfMonth()->format('d');

            // 日別の送信数とバウンス数を取得（専用回線のみ対象）
            $send_data_result = $this->SendCount_repository->getDailyCarrierCount($exec_search_date, $client_id, $client_code, config('const.receive_total_opt.VIP_SEND_TYPE.VIP'));
            $bounce_data_result = $this->SesCarrierPermanentBounces_repository->getDailyBounceCount($search_date, $client_id, $client_code);
        }

        // バウンス率の計算
        $aggregate_data = $this->calculateBounceRateByPeriod($send_data_result, $bounce_data_result, $start_of_heading, $end_of_heading);

        // キャリア別合計バウンス率を計算
        $carrier_total_data = $this->calculateTotalCarrierBounceRate($send_data_result, $bounce_data_result);

        // 全体の合計バウンス率を計算
        $all_total_data = $carrier_total_data['total'] ?? 0;

        // 直近24時間カード用の時刻ラベル
        $now_date_label = Carbon::now()->format('Y-m-d H:i:s');
        $before_date_label = Carbon::now()->subDay()->format('Y-m-d H:i:s');
        //dump($daily_bounce_rate, $aggregate_data);

        return view('bounce_rate_total.index', compact(
            'search_type',
            'search_date',
            'display_date',
            'aggregate_data',
            'time_total_data',
            'carrier_total_data',
            'all_total_data',
            'total_daily_bounce_data',
            'total_daily_send',
            'daily_bounce_rate',
            'carrier_transfer_settings',
            'start_of_heading',
            'end_of_heading',
            'next_result_date',
            'previous_result_date',
            'now_date',
            'now_date_label',
            'before_date_label',
            'client_code_data_sel',
            'client_code'
        ));
    }

    /**
     * キャリアの転送を停止する
     *
     * @param string $client_code
     * @param string $carrier
     * @return \Illuminate\Http\RedirectResponse
     */
    public function stopTransfer(Request $request)
    {
        $client_code = $request->input('client_code');
        $carrier = $request->input('carrier');

        try {
            // 転送停止処理
            $result = $this->TransferSendSetting_repository->stopCarrierTransfer($client_code, $carrier);

            if ($result) {
                // 成功時
                return redirect()->route('bounce_rate_total.index')
                    ->with('success', "転送停止に成功しました。\nキャリア：{$carrier}");
            } else {
                // 失敗時
                return redirect()->route('bounce_rate_total.index')
                    ->withErrors(['errors' => "転送停止に失敗しました。\nキャリア：{$carrier}"]);
            }
        } catch (\Exception $e) {
            return redirect()->route('bounce_rate_total.index')
                ->withErrors(['errors' => "転送停止に失敗しました。\nキャリア：{$carrier}"]);
        }
    }

    /**
     * 直近24時間のバウンス率を計算する（キャリアにtotalを追加）
     *
     * @param array $send_data 送信数データ（total無し）
     * @param array $bounce_data バウンス数データ（total無し）
     * @return array
     */
    private function calculateBounceRate($send_data, $bounce_data)
    {
        $carrier_collection = collect(config('const.CARRIER_LIST'));
        $aggregate_rate_data = [];

        // 各キャリアのバウンス率を計算
        foreach ($carrier_collection as $carrier) {
            $send_count = $send_data[$carrier] ?? 0;
            $bounce_count = $bounce_data[$carrier] ?? 0;

            // バウンス率を計算
            $bounce_rate = ($send_count > 0) ? round(($bounce_count / $send_count) * 100, 2) : 0;
            $aggregate_rate_data[$carrier] = $bounce_rate;
        }

        // 合計のバウンス率を計算
        $total_send = array_sum($send_data);
        $total_bounce = array_sum($bounce_data);
        $aggregate_rate_data['total'] = ($total_send > 0) ? round(($total_bounce / $total_send) * 100, 2) : 0;

        return $aggregate_rate_data;
    }

    /**
     * 時間別・日別のバウンス率を計算する（キャリアにtotalを追加）
     *
     * @param array $send_data 送信数データ（total無し）
     * @param array $bounce_data バウンス数データ（total無し）
     * @param int $start_of_heading 時間別の始まりの値（0時、または月初）
     * @param int $end_of_heading 時間別の終わりの値（23時、または月末）
     * @return array
     */
    private function calculateBounceRateByPeriod($send_data, $bounce_data, $start_of_heading, $end_of_heading)
    {
        $aggregate_rate_data = [];

        // 各期間（時間または日）ごとの処理
        $period = $start_of_heading;
        for ($period; $period <= $end_of_heading; $period++) {
            if (!isset($send_data[$period]) || !isset($bounce_data[$period])) {
                $aggregate_rate_data[$period] = $this->calculateBounceRate([], []);
                continue;
            }
            // 各期間ごとにcalculateBounceRateを使って計算
            $aggregate_rate_data[$period] = $this->calculateBounceRate($send_data[$period], $bounce_data[$period]);
        }

        return $aggregate_rate_data;
    }

    /**
     * 期間全体（時間別・日別）のキャリア別合計バウンス率を計算する
     *
     * @param array $send_data   送信数データ（期間×キャリア）
     * @param array $bounce_data バウンス数データ（期間×キャリア）
     * @return array キャリア別バウンス率（total キーを含む）
     */
    private function calculateTotalCarrierBounceRate(array $send_data, array $bounce_data): array
    {
        $carrier_collection = collect(config('const.CARRIER_LIST'));

        // キャリア別の総送信数・総バウンス数を初期化
        $total_send = $carrier_collection->mapWithKeys(function ($carrier) {
            return [$carrier => 0];
        })->toArray();
        $total_bounce = $carrier_collection->mapWithKeys(function ($carrier) {
            return [$carrier => 0];
        })->toArray();

        // 送信数を加算
        foreach ($send_data as $period_data) {
            foreach ($carrier_collection as $carrier) {
                if (isset($period_data[$carrier])) {
                    $total_send[$carrier] += $period_data[$carrier];
                }
            }
        }

        // バウンス数を加算
        foreach ($bounce_data as $period_data) {
            foreach ($carrier_collection as $carrier) {
                if (isset($period_data[$carrier])) {
                    $total_bounce[$carrier] += $period_data[$carrier];
                }
            }
        }

        // 既存のcalculateBounceRateメソッドでバウンス率へ変換
        return $this->calculateBounceRate($total_send, $total_bounce);
    }
}
