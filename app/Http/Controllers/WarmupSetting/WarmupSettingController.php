<?php

namespace App\Http\Controllers\WarmupSetting;

use App\Http\Controllers\Controller;
use App\Http\Requests\WarmupSetting\WarmupSettingRequest;
use App\Repositories\filter\OptSettingSesDomainListRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Warmup\D_WarmupSettingRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Warmup\M_WarmupAddressGroupRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Warmup\M_WarmupMailContentGroupRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Warmup\M_WarmupScheduleGroupRepositoryInterface;
use App\Repositories\filter\WarmupSettingRepositoryInterface;
use App\Repositories\filter\WarmupQueueRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Arr;

class WarmupSettingController extends Controller
{
    protected $optSettingSesDomainList_repository;
    protected $M_WarmupAddressGroup_repository;
    protected $M_WarmupMailContentGroup_repository;
    protected $M_WarmupScheduleGroup_repository;
    protected $D_WarmupSetting_repository;
    protected $WarmupSettingRepository;
    protected $WarmupQueueRepository;

    // FROMドメインの指定インスタンス
    const FROM_DOMAIN_INSTANCE = 'postfix-1';

    public function __construct(
        OptSettingSesDomainListRepositoryInterface $optSettingSesDomainList_repository,
        M_WarmupAddressGroupRepositoryInterface $M_WarmupAddressGroup_repository,
        M_WarmupMailContentGroupRepositoryInterface $M_WarmupMailContentGroup_repository,
        M_WarmupScheduleGroupRepositoryInterface $M_WarmupScheduleGroup_repository,
        D_WarmupSettingRepositoryInterface $D_WarmupSetting_repository,
        WarmupSettingRepositoryInterface $WarmupSettingRepository,
        WarmupQueueRepositoryInterface $WarmupQueueRepository,
    ) {
        $this->optSettingSesDomainList_repository = $optSettingSesDomainList_repository;
        $this->M_WarmupAddressGroup_repository = $M_WarmupAddressGroup_repository;
        $this->M_WarmupMailContentGroup_repository = $M_WarmupMailContentGroup_repository;
        $this->M_WarmupScheduleGroup_repository = $M_WarmupScheduleGroup_repository;
        $this->D_WarmupSetting_repository = $D_WarmupSetting_repository;
        $this->WarmupSettingRepository = $WarmupSettingRepository;
        $this->WarmupQueueRepository = $WarmupQueueRepository;
    }

    /**
     * GETの処理（アクセス時、エラー時）
     *
     * @return void
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;
        $client_code = $request->client_code;   // 顧客コード ミドルウェアでチェック済みの値が入る

        // 各種データ格納配列 登録画面から遷移した場合はリクエストに値がある
        $local_part = $request->local_part ?? '';
        $from_domain = $request->from_domain ?? '';
        $address_group_id = $request->address_group_id ?? '';
        $mail_content_group_id = $request->mail_content_group_id ?? '';
        $schedule_group_id = $request->schedule_group_id ?? '';
        $start_date = $request->start_date ?? '';

        $warmup_address_group = [];

        // ミドルウェアでエラーが発生した場合
        // 管理コードチェック・MongoDB接続設定のエラー
        if (session()->has('fatal_error')) {
            return redirect()->back()->withErrors(['errors' => '設定に失敗しました。']);
        }

        // Fromドメインの取得
        $from_domain_data = $this->optSettingSesDomainList_repository->getDomainListByInstance($client_code, self::FROM_DOMAIN_INSTANCE);
        $from_domain_list = $from_domain_data->pluck('domain', 'domain')->toArray(); // selectで表示するため、キーも値もdomainにする
        // 「宛先アドレスグループ」の取得
        $warmup_address_group_data = $this->M_WarmupAddressGroup_repository->getAll()->toArray();
        $warmup_address_group = array_column($warmup_address_group_data, 'group_name', 'id');
        // 「メールグループ」の取得
        $warmup_mail_group_data = $this->M_WarmupMailContentGroup_repository->getAll()->toArray();
        $warmup_mail_group = array_column($warmup_mail_group_data, 'group_name', 'id');
        // 「スケジュールグループ」の取得
        $warmup_schedule_group_data = $this->M_WarmupScheduleGroup_repository->getAll()->toArray();
        $warmup_schedule_group = array_column($warmup_schedule_group_data, 'group_name', 'id');

        // 初回選択用のデフォルト値 キーを渡す
        $default_address_group_id = $address_group_id ?: array_key_first($warmup_address_group) ?: '';
        $default_mail_content_group_id = $mail_content_group_id ?: array_key_first($warmup_mail_group) ?: '';
        $default_schedule_group_id = $schedule_group_id ?: array_key_first($warmup_schedule_group) ?: '';

        return view('warmup_setting.index', compact(
            'client_code',
            'from_domain_list',
            'warmup_address_group',
            'warmup_mail_group',
            'warmup_schedule_group',
            'local_part',
            'from_domain',
            'address_group_id',
            'mail_content_group_id',
            'schedule_group_id',
            'start_date',
            'default_address_group_id',
            'default_mail_content_group_id',
            'default_schedule_group_id'
        ));
    }


    /**
     * POSTの処理（設定保存時）
     * ウォームアップ設定を保存する
     *
     * MongoDB:
     * - warmup_settingsコレクション: 詳細な設定情報（アドレス、メール内容、スケジュール等）
     * - warmup_queuesコレクション: 実行スケジュールキュー
     *
     * MySQL:
     * - WarmupSetting: 基本情報（client_id, mongo_id, group_id等）
     *
     * @param  WarmupSettingRequest  $request  設定フォームの入力値（バリデーション済み）
     * @return void  保存成功時:リダイレクト、失敗時:エラーメッセージ付きリダイレクト
     */
    public function store(WarmupSettingRequest $request)
    {
        try {
            // ユーザー情報取得
            $user = Auth::user();
            $client_id = $user->client_id;
            $client_code = $request->client_code;

            // 初期化
            $status = array_search('開始前', config('const.warmup_history.WARMUP_STATUS'));

            if (session()->has('fatal_error')) {
                throw new \Exception('ミドルウェアでエラーが発生しました。');
            }

            // フォームから入力値取得
            $local_part = $request->local_part;
            $from_domain = $request->from_domain;
            $address_group_id = $request->address_group_id;
            $mail_content_group_id = $request->mail_content_group_id;
            $schedule_group_id = $request->schedule_group_id;
            $start_date = $request->start_date;

            // 各グループデータ取得
            $address_group = $this->M_WarmupAddressGroup_repository->getById($address_group_id);
            $mail_content_group = $this->M_WarmupMailContentGroup_repository->getById($mail_content_group_id);
            $schedule_group = $this->M_WarmupScheduleGroup_repository->getById($schedule_group_id);

            // 存在しない場合はエラー
            if (
                !$address_group || !$address_group->warmupAddresses ||
                !$mail_content_group ||
                !$schedule_group || !$schedule_group->scheduleDetails
            ) {
                throw new \Exception('存在しないグループです。');
            }

            // アドレスリスト、メールコンテンツ、スケジュールリスト整形
            $address_list = array_column($address_group->warmupAddresses->toArray(), 'mail_address');
            $mail_content = $mail_content_group->mail_content;
            $schedule_details = $schedule_group->scheduleDetails;

            // MongoDB用スケジュールデータ整形
            $schedules = [];
            foreach ($schedule_details as $detail) {
                $times = explode(',', $detail->times);
                $schedules[] = [
                    'day' => (int) $detail->day,
                    'times' => $times,
                    'wait_time' => (int) $detail->wait_time,
                    'send_limit' => (int) $detail->send_limit,
                    'hourly_limit' => (int) $detail->hourly_limit,
                ];
            }

            $now_date_time = Carbon::now()->format('Y-m-d H:i:s');

            // MongoDB warmup_settingコレクションに保存
            $warmup_setting_data = [
                'local_part' => $local_part,
                'from_domain' => $from_domain,
                'address_group' => $address_list,
                'mail_content_group' => $mail_content,
                'schedule_group' => ['schedules' => $schedules],
                'status' => $status,
                'start_date' => $start_date,
                'ins_date' => $now_date_time,
                'upd_date' => $now_date_time,
            ];
            $mongoId = $this->WarmupSettingRepository->saveWarmupSetting($client_code, $warmup_setting_data);

            // SQL用データを準備
            $sql_data = [
                'client_id' => $client_id,
                'client_code' => $client_code,
                'warmup_mongo_id' => (string) $mongoId,
                'address_group_id' => $address_group_id,
                'mail_content_group_id' => $mail_content_group_id,
                'schedule_group_id' => $schedule_group_id,
                'from_domain' => $from_domain,
                'local_part' => $local_part,
                'start_date' => $start_date,
                'ins_date' => $now_date_time,
                'upd_date' => $now_date_time,
                'stop_date' => null,
                'status' => $status,
            ];

            // キュー生成とSQL保存をまとめて呼び出し
            try {
                $this->generateMongoQueues($client_code, $schedules, $address_list, $mongoId, $now_date_time, $start_date);
                $this->saveSqlSetting($sql_data, $client_code, $mongoId);
            } catch (\Exception $e) {
                // エラー時にMongoDB登録を取り消す
                $this->WarmupQueueRepository->deleteWarmupQueue($client_id, $client_code, $mongoId);
                $this->WarmupSettingRepository->deleteWarmupSetting($client_id, $client_code, $mongoId);
                throw $e;
            }

            return $this->redirectWithTabId('warmup_setting.index')
                ->with('message', 'ウォームアップ設定を保存しました。');
        } catch (\Exception $e) {
            return $this->redirectWithTabId('warmup_setting.index')
                ->withErrors(['errors' => 'ウォームアップ設定の保存に失敗しました。']);
        }
    }


    /**
     * MongoDB向けウォームアップキューを生成する
     * MongoDBにトランザクションがないため
     * queue生成・SQL登録をトランザクション代替としてtryで保護
     *
     * データ構造
     * schedule_group:
     *     schedules:
     *         - day: 1
     *         - times: ['10:00', '11:00']
     *         - wait_time: 10
     *         - send_limit: 10
     *         - hourly_limit: 10
     *
     * @param string $client_code   顧客コード
     * @param array  $schedules      スケジュール配列
     * @param array  $address_list   アドレスリスト
     * @param mixed  $mongoId        MongoDB設定ID
     * @param string $now_date_time  現在日時
     * @param string $start_date     開始日（Y-m-d形式）
     * @return void
     */
    private function generateMongoQueues(string $client_code, array $schedules, array $address_list, $mongoId, string $now_date_time, string $start_date): void
    {
        // スケジュール配列のループ
        foreach ($schedules as $schedule) {
            // 配信開始時間のループ
            foreach ($schedule['times'] as $time) {
                // 時間が空の場合、空データを作成し、次の日へ
                if (trim($time) === '') {
                    $queue_data = [
                        'warmup_id' => $mongoId,
                        'day' => $schedule['day'],
                        'scheduled_time' => '',
                        'addresses' => [],
                        'send_checker' => false,
                        'upd_date' => $now_date_time,
                        'execution_date' => Carbon::createFromFormat('Y-m-d', $start_date)
                            ->addDays($schedule['day'] - 1)
                            ->format('Y-m-d'),
                        'status' => 0, // 0: 未実行 1: 完了
                    ];
                    $this->WarmupQueueRepository->saveWarmupQueue($client_code, $queue_data);
                    break; // 10:00,,12:00 のようなデータは存在しないため、次の日へ
                }

                $addresses = $address_list; // 宛先アドレスリストのコピー

                if (count($addresses) > $schedule['hourly_limit']) {
                    // 「宛先アドレス」が「時間ごとの送信上限」より多い場合、ランダムに選択してリストを作成
                    $addresses = Arr::random($addresses, $schedule['hourly_limit']);
                }

                // バッチリストの作成
                // 「待機時間」が0の場合、1つのバッチリストにする
                // 処理するトータルのアドレス数 / 1送信処理の通数 でバッチ数を算出 例：11/10 = 1.1 小数点以下切り上げ 2バッチ
                $batches = $schedule['wait_time'] === 0 ? [$addresses] : array_chunk($addresses, $schedule['send_limit']);
                $base_time = Carbon::createFromFormat('H:i', $time);

                // バッチリストのループ
                foreach ($batches as $index => $addresses_array) {
                    // メールアドレスが空の場合、空のキューを作成
                    if (empty($addresses_array)) {
                        $queue_data = [
                            'warmup_id' => $mongoId,
                            'day' => $schedule['day'],
                            'scheduled_time' => '',
                            'addresses' => [],
                            'send_checker' => false,
                            'upd_date' => $now_date_time,
                            'execution_date' => Carbon::createFromFormat('Y-m-d', $start_date)
                                ->addDays($schedule['day'] - 1)
                                ->format('Y-m-d'),
                            'status' => 0, // 0: 未実行 1: 完了
                        ];
                        $this->WarmupQueueRepository->saveWarmupQueue($client_code, $queue_data);
                        continue;
                    }

                    $scheduled = $base_time->copy() // コピーしないと、$base_timeが変更されてしまう
                        ->addMinutes($schedule['wait_time'] * $index) // 待ち時間を加算 初回はそのままの時間
                        ->format('H:i');

                    $queue_data = [
                        'warmup_id' => $mongoId,
                        'day' => $schedule['day'],
                        'scheduled_time' => $scheduled,
                        'addresses' => $addresses_array,
                        'send_checker' => $index === count($batches) - 1, // 最後のバッチの場合はtrue
                        'upd_date' => $now_date_time,
                        'execution_date' => Carbon::createFromFormat('Y-m-d', $start_date)
                            ->addDays($schedule['day'] - 1)
                            ->format('Y-m-d'),
                        'status' => 0, // 0: 未実行 1: 完了
                    ];
                    $this->WarmupQueueRepository->saveWarmupQueue($client_code, $queue_data);
                }
            }
        }
    }

    /**
     * SQL保存処理をトランザクション内で実行する
     * WarmupSettingテーブルに保存し、
     * warmup_settingコレクションにsqlのidを追加
     *
     * @param array $sql_data
     * @param string $client_code
     * @param mixed $mongoId
     * @return void
     */
    private function saveSqlSetting(array $sql_data, string $client_code, $mongoId): void
    {
        // commit と rollback を自動で行ってくれる
        DB::transaction(
            function () use ($sql_data, $client_code, $mongoId) {
                // D_WarmupSettingテーブルに既存レコードがあるか確認し、あれば更新、なければ新規登録
                $existing = $this->D_WarmupSetting_repository->getByMongoId($client_code, $mongoId);
                if ($existing) {
                    // 既存レコードがある場合、更新
                    $this->D_WarmupSetting_repository->update($existing->id, $sql_data);
                    $recordId = $existing->id;
                } else {
                    // 既存レコードがない場合、新規登録
                    $record = $this->D_WarmupSetting_repository->store($sql_data);
                    $recordId = $record->id;
                }

                // warmup_settingコレクションにsqlのidを追加または更新
                $this->WarmupSettingRepository->updateWarmupSetting(
                    $client_code,
                    $mongoId,
                    ['sql_warmup_setting_id' => $recordId]
                );
            }
        );
    }

    /**
     * ウォームアップ設定の重複チェック
     * 同じFROMアドレス（ローカルパート + ドメイン）かつスケジュールが被っている場合に確認が必要
     *
     * @param  Request  $request  チェック用リクエスト
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkDuplicate(Request $request)
    {
        try {
            $local_part = $request->local_part;
            $from_domain = $request->from_domain;
            $schedule_group_id = $request->schedule_group_id;
            $client_code = $request->client_code;

            // 入力値のバリデーション
            if (empty($local_part) || empty($from_domain) || empty($schedule_group_id) || empty($client_code)) {
                return response()->json([
                    'success' => false,
                    'message' => '必要なパラメータが不足しています。'
                ]);
            }

            // 選択されたスケジュールグループの詳細を取得
            $input_schedule_group = $this->M_WarmupScheduleGroup_repository->getById($schedule_group_id);
            if (!$input_schedule_group || !$input_schedule_group->scheduleDetails) {
                return response()->json([
                    'success' => false,
                    'message' => 'スケジュールグループが見つかりません。'
                ]);
            }

            // 同じFROMアドレスのウォームアップ設定を取得
            $existing_settings = $this->D_WarmupSetting_repository->findExactFromAddressAndStatus(
                $local_part,
                $from_domain,
                [
                    array_search('開始前', config('const.warmup_history.WARMUP_STATUS')),
                    array_search('実施中', config('const.warmup_history.WARMUP_STATUS'))
                ]
            );

            // 重複チェック
            $duplicates = [];
            foreach ($existing_settings as $setting) {
                // 設定に関連するスケジュールグループを取得
                $existing_schedule_group = $this->M_WarmupScheduleGroup_repository->getByIdsAll([$setting->schedule_group_id])->first();
                if (!$existing_schedule_group || !$existing_schedule_group->scheduleDetails) {
                    continue;
                }

                // スケジュールの重複をチェック
                $schedule_conflict = $this->checkScheduleConflict(
                    $input_schedule_group->scheduleDetails,
                    $existing_schedule_group->scheduleDetails
                );

                if ($schedule_conflict) {
                    $duplicates[] = [
                        'id' => $setting->id,
                        'local_part' => $setting->local_part,
                        'from_domain' => $setting->from_domain,
                        'status' => config('const.warmup_history.WARMUP_STATUS')[$setting->status],
                        'start_date' => $setting->start_date
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'has_duplicates' => count($duplicates) > 0,
                'duplicates' => $duplicates
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'エラーが発生しました: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * スケジュール詳細の重複をチェック
     * 同じdayかつ「時（hour）」が重複する場合にtrueを返す
     *
     * @param \Illuminate\Support\Collection $input_details 入力されたスケジュール詳細
     * @param \Illuminate\Support\Collection $existing_details 既存のスケジュール詳細
     * @return bool 重複がある場合はtrue
     */
    private function checkScheduleConflict($input_details, $existing_details)
    {
        foreach ($input_details as $input_detail) {
            foreach ($existing_details as $existing_detail) {
                // 同じ日のスケジュールがあるか
                if ($input_detail->day === $existing_detail->day) {
                    // 時間の配列を作成
                    $input_times = explode(',', $input_detail->times);
                    $existing_times = explode(',', $existing_detail->times);

                    // 時間の重複を「時（hour）」単位でチェック（1つでも重複があればtrue）
                    foreach ($input_times as $input_time) {
                        $input_time = trim($input_time);
                        if ($input_time === '') continue;

                        // 入力時刻の「時」部分を取得
                        $input_hour = null;
                        if (preg_match('/^(\d{1,2})/', $input_time, $matches)) {
                            $input_hour = (int)$matches[1];
                        } else {
                            continue;
                        }

                        foreach ($existing_times as $existing_time) {
                            $existing_time = trim($existing_time);
                            if ($existing_time === '') continue;

                            // 既存時刻の「時」部分を取得
                            $existing_hour = null;
                            if (preg_match('/^(\d{1,2})/', $existing_time, $matches2)) {
                                $existing_hour = (int)$matches2[1];
                            } else {
                                continue;
                            }

                            // 「時」単位で一致していれば重複とみなす
                            if ($input_hour === $existing_hour) {
                                return true;
                            }
                        }
                    }
                }
            }
        }

        return false;
    }
}
