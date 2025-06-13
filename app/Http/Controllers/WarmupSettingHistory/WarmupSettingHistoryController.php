<?php

namespace App\Http\Controllers\WarmupSettingHistory;

use App\Http\Controllers\Controller;
use App\Http\Requests\Setting\SettingRequest;
use App\Repositories\filter\OptSettingSesDomainListRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Warmup\M_WarmupAddressGroupRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Warmup\M_WarmupMailContentGroupRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Warmup\M_WarmupScheduleGroupRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Warmup\D_WarmupSettingRepositoryInterface;
use App\Repositories\filter\WarmupSettingRepositoryInterface;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class WarmupSettingHistoryController extends Controller
{
    protected $optSettingSesDomainList_repository;
    protected $M_Client_repository;
    protected $M_WarmupAddressGroup_repository;
    protected $M_WarmupMailContentGroup_repository;
    protected $M_WarmupScheduleGroup_repository;
    protected $D_WarmupSetting_repository;
    protected $warmupSetting_repository;

    // FROMドメインの指定インスタンス
    const FROM_DOMAIN_INSTANCE = 'postfix-1';

    const METHOD_MODE_GET = "GET";                  // GET送信
    const METHOD_MODE_POST = "POST";                // POST送信

    public function __construct(
        OptSettingSesDomainListRepositoryInterface $optSettingSesDomainList_repository,
        M_ClientRepositoryInterface $M_Client_repository,
        M_WarmupAddressGroupRepositoryInterface $M_WarmupAddressGroup_repository,
        M_WarmupMailContentGroupRepositoryInterface $M_WarmupMailContentGroup_repository,
        M_WarmupScheduleGroupRepositoryInterface $M_WarmupScheduleGroup_repository,
        WarmupSettingRepositoryInterface $warmupSetting_repository,
        D_WarmupSettingRepositoryInterface $D_WarmupSetting_repository,
    ) {
        $this->optSettingSesDomainList_repository = $optSettingSesDomainList_repository;
        $this->M_Client_repository = $M_Client_repository;
        $this->M_WarmupAddressGroup_repository = $M_WarmupAddressGroup_repository;
        $this->M_WarmupMailContentGroup_repository = $M_WarmupMailContentGroup_repository;
        $this->M_WarmupScheduleGroup_repository = $M_WarmupScheduleGroup_repository;
        $this->warmupSetting_repository = $warmupSetting_repository;
        $this->D_WarmupSetting_repository = $D_WarmupSetting_repository;
    }

    /**
     * GETの処理（アクセス時、エラー時）
     *
     * @return void
     */
    public function index(Request $request)
    {
        // ミドルウェアでエラーが発生した場合
        if (session()->has('fatal_error')) {
            // 一時的な対応
            abort(403);
        }

        // 検索項目を初期化
        $client_id = '';
        $status = '';
        $local_part = '';
        $from_domain = '';
        $address_group_name = '';
        $mail_content_group_name = '';
        $schedule_group_name = '';
        $ins_date = [];
        $ins_date['from'] = '';
        $ins_date['to'] = '';
        $start_date = [];
        $start_date['from'] = '';
        $start_date['to'] = '';
        $display_count_id = key(config('const.DISPLAY_RESULT_COUNT'));

        // リダイレクトのページを保持
        if (!$request->has('page')) {
            $request->merge(['page' => session('page')]);
        }

        // 検索フォームの折り畳むかのフラグ
        $search_form_close_flag = false;

        $method = $request->method();
        // 初回アクセス・ページ移動
        if ($method == self::METHOD_MODE_GET) {
            // ページング・中止メソッドからのリダイレクト
            if (!empty($request->page) || session('stop_method')) {
                // セッションから検索条件を取得
                $session = $request->session()->get('search_warmup_setting');
                if (!empty($session)) {
                    //検索フォームを折り畳むかのフラグ(trueで畳む)
                    $search_form_close_flag = true;

                    // セッションから検索条件を取得
                    $client_id = $session['client_id'] ?? $client_id;
                    $status = $session['status'] ?? $status;
                    $local_part = $session['local_part'] ?? $local_part;
                    $from_domain = $session['from_domain'] ?? $from_domain;
                    $address_group_name = $session['address_group_name'] ?? $address_group_name;
                    $mail_content_group_name = $session['mail_content_group_name'] ?? $mail_content_group_name;
                    $schedule_group_name = $session['schedule_group_name'] ?? $schedule_group_name;
                    $ins_date = $session['ins_date'] ?? $ins_date;
                    $start_date = $session['start_date'] ?? $start_date;
                    $display_count_id = $session['display_count_id'] ?? $display_count_id;
                }
            } else {
                // 初回アクセス時
                $request->session()->forget('search_warmup_setting');

                // セッションに検索条件を保存
                $request->session()->put('search_warmup_setting', [
                    'client_id' => $client_id,
                    'status' => $status,
                    'local_part' => $local_part,
                    'from_domain' => $from_domain,
                    'address_group_name' => $address_group_name,
                    'mail_content_group_name' => $mail_content_group_name,
                    'schedule_group_name' => $schedule_group_name,
                    'ins_date' => $ins_date,
                    'start_date' => $start_date,
                    'display_count_id' => $display_count_id,
                ]);
            }
        } elseif ($method == self::METHOD_MODE_POST) {
            // 検索時や表示件数変更時
            // 検索フォームの折り畳むかのフラグ(trueで畳む)
            $search_form_close_flag = true;

            // 検索フォームから検索条件を取得
            $client_id = $request->client_id;
            $status = $request->status;
            $local_part = $request->local_part;
            $from_domain = $request->from_domain;
            $address_group_name = $request->address_group_name;
            $mail_content_group_name = $request->mail_content_group_name;
            $schedule_group_name = $request->schedule_group_name;
            $ins_date = $request->ins_date;
            $start_date = $request->start_date;
            $display_count_id = $request->display_count_id;

            if (!empty($ins_date['from'])) {
                $ins_date['from'] = Carbon::parse($request->ins_date['from'])->format('Y-m-d H:i:00');
            }
            if (!empty($ins_date['to'])) {
                $ins_date['to'] = Carbon::parse($request->ins_date['to'])->format('Y-m-d H:i:59');
            }

            if (!empty($start_date['from'])) {
                $start_date['from'] = Carbon::parse($request->start_date['from'])->format('Y-m-d H:i:00');
            }
            if (!empty($start_date['to'])) {
                $start_date['to'] = Carbon::parse($request->start_date['to'])->format('Y-m-d H:i:59');
            }

            // セッションに検索条件を保存
            $request->session()->put('search_warmup_setting', [
                'client_id' => $client_id,
                'status' => $status,
                'local_part' => $local_part,
                'from_domain' => $from_domain,
                'address_group_name' => $address_group_name,
                'mail_content_group_name' => $mail_content_group_name,
                'schedule_group_name' => $schedule_group_name,
                'ins_date' => $ins_date,
                'start_date' => $start_date,
                'display_count_id' => $display_count_id,
            ]);
        }

        // ------- 検索フォーム表示データ取得 ---------
        // OPT+/MAIL+を利用している顧客 トライアルでも有効であれば取得する
        $opt_mail_client_list = $this->M_Client_repository
            ->getOptMailClientList()
            ->pluck('client_name', 'client_id')
            ->prepend('全て', '')
            ->toArray();
        // ステータス（先頭に「全て」を追加）
        $status_list = collect(config('const.warmup_history.WARMUP_STATUS'))
            ->prepend('全て', '')
            ->toArray();
        // 「宛先アドレスグループ」の取得（先頭に「全て」を追加）
        $item_address_group = $this->M_WarmupAddressGroup_repository
            ->getAllWithFlags()
            ->pluck('group_name', 'group_name')
            ->unique()  // 重複を除去
            ->prepend('全て', '')
            ->toArray();
        // 「メール内容グループ」の取得（先頭に「全て」を追加）
        $item_mail_group = $this->M_WarmupMailContentGroup_repository
            ->getAllWithFlags()
            ->pluck('group_name', 'group_name')
            ->unique()  // 重複を除去
            ->prepend('全て', '')
            ->toArray();
        // 「スケジュールグループ」の取得（先頭に「全て」を追加）
        $item_schedule_group = $this->M_WarmupScheduleGroup_repository
            ->getAllWithFlags()
            ->pluck('group_name', 'group_name')
            ->unique()  // 重複を除去
            ->prepend('全て', '')
            ->toArray();


        // ------- 検索データ取得 ---------
        // 表示件数
        $display_count_list = array_map(function ($value) {
            return number_format($value); // 数値をカンマ区切りにする
        }, config('const.DISPLAY_RESULT_COUNT'));

        // 件数の取得
        $display_count = config('const.DISPLAY_RESULT_COUNT.' . $display_count_id);

        $where_param = [
            'client_id' => $client_id,
            'status' => $status,
            'local_part' => $local_part,
            'from_domain' => $from_domain,
            'address_group_name' => $address_group_name,
            'mail_content_group_name' => $mail_content_group_name,
            'schedule_group_name' => $schedule_group_name,
            'ins_date' => $ins_date,
            'start_date' => $start_date,
        ];

        // 検索データ取得（withを利用して紐づく各グループの詳細データを取得）
        $warmup_setting_data = $this->D_WarmupSetting_repository->getWarmupSettingDataBySearchForm($display_count, $where_param);

        // 開始日のフォーマット調整
        $warmup_setting_data->map(function ($item) {
            $item->start_date = Carbon::parse($item->start_date)->format('Y-m-d');
            return $item;
        });
        // 完了予定日のフォーマット調整
        // 各ウォームアップ設定データに対して、スケジュール詳細の最大dayを取得し、start_dateに加算してend_dateを算出
        $warmup_setting_data->map(function ($item) {
            // スケジュールグループが存在し、スケジュール詳細がある場合のみ処理
            if ($item->scheduleGroup && $item->scheduleGroup->scheduleDetails && $item->start_date) {
                // 最大dayを取得
                $max_day = $item->scheduleGroup->scheduleDetails->max('day');
                if ($max_day) {
                    // start_dateに(max_day - 1)日を加算してend_dateを算出
                    $item->end_date = Carbon::parse($item->start_date)->addDays($max_day - 1)->format('Y-m-d');
                } else {
                    $item->end_date = null;
                }
            } else {
                $item->end_date = null;
            }
            return $item;
        });

        return view('warmup_setting_history.index', compact(
            'search_form_close_flag',
            'opt_mail_client_list',
            'client_id',
            'status_list',
            'status',
            'local_part',
            'from_domain',
            'item_address_group',
            'address_group_name',
            'item_mail_group',
            'mail_content_group_name',
            'item_schedule_group',
            'schedule_group_name',
            'ins_date',
            'start_date',
            'display_count_id',
            'display_count_list',
            'warmup_setting_data',
        ));
    }

    /**
     * 中止ボタン押下時の処理
     *
     * MongoDBとSQLのウォームアップ設定ステータスを中止済みに更新する
     *
     * @param int $id 中止対象ID
     * @return \Illuminate\Http\RedirectResponse
     * @throws HttpException
     */
    public function stop(Request $request, $id)
    {
        try {
            // フラッシュで検索条件を保持
            session()->flash('stop_method', true);

            // レコード取得
            $record = $this->D_WarmupSetting_repository->getById($id);
            if (!$record) {
                throw new \Exception('対象のウォームアップ設定が見つかりません');
            }

            $client_code = $record->client_code;
            $mongoId = $record->warmup_mongo_id;
            $status = array_search('中止済み', config('const.warmup_history.WARMUP_STATUS'));

            DB::transaction(function () use ($id, $client_code, $mongoId, $status) {
                // SQL更新
                $updated = $this->D_WarmupSetting_repository->stop($id);
                if (!$updated) {
                    throw new \Exception('SQLステータス更新に失敗しました');
                }
                // MongoDB更新
                $mongoUpdated = $this->warmupSetting_repository->updateWarmupSetting(
                    $client_code,
                    $mongoId,
                    ['status' => $status, 'stop_date' => date('Y-m-d H:i:s')]
                );
                if (!$mongoUpdated) {
                    throw new \Exception('MongoDBステータス更新に失敗しました');
                }
            });
        } catch (\Exception $e) {
            return redirect()->route('warmup_setting_history.index')
                ->with('page', $request->page)
                ->withErrors(['errors' => '中止に失敗しました。']);
        }

        // 完了メッセージ
        return redirect()->route('warmup_setting_history.index')
            ->with('page', $request->page)
            ->with('message', 'ウォームアップを中止しました');
    }

    /**
     * 再セットボタン押下時の処理
     *
     * 選択された行のグループ設定が有効かチェックし、ウォームアップ設定画面へ遷移
     *
     * @param int $id 再セット対象ID
     * @return \Illuminate\Http\RedirectResponse
     */
    public function reset(Request $request, $id)
    {
        try {
            // レコード取得
            $record = $this->D_WarmupSetting_repository->getById($id);
            $error['errors'] = 'エラーが発生しました。';

            if (!$record) {
                $error['errors'] = '対象のウォームアップ設定が見つかりません';
                throw new \Exception();
            }

            // 各グループの取得と検証
            $address_group = $this->M_WarmupAddressGroup_repository->getByIdAll($record->address_group_id);
            $mail_content_group = $this->M_WarmupMailContentGroup_repository->getByIdAll($record->mail_content_group_id);
            $schedule_group = $this->M_WarmupScheduleGroup_repository->getByIdAll($record->schedule_group_id);

            // グループの存在チェック
            if (!$address_group || !$mail_content_group || !$schedule_group) {
                $error['errors'] = '関連するグループが見つかりません。';
                throw new \Exception();
            }

            // 削除済み・更新済みチェック
            if ($address_group->is_deleted || $mail_content_group->is_deleted || $schedule_group->is_deleted) {
                $error['errors'] = '再セット：削除されたグループが含まれています。';
                throw new \Exception();
            }
            if ($address_group->is_updated || $mail_content_group->is_updated || $schedule_group->is_updated) {
                $error['errors'] = '再セット：更新されたグループが含まれています。';
                throw new \Exception();
            }

            // ウォームアップ設定画面へリダイレクト（パラメータ付き）
            return redirect()->route('warmup_setting.index', [
                'address_group_id' => $record->address_group_id,
                'mail_content_group_id' => $record->mail_content_group_id,
                'schedule_group_id' => $record->schedule_group_id,
            ]);
        } catch (\Exception $e) {
            return redirect()->route('warmup_setting_history.index')
                ->with('page', $request->page)
                ->withErrors($error);
        }
    }
}
