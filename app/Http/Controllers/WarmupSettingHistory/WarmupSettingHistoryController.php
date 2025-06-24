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
        $search_form_close_flag = false;

        // ミドルウェアでエラーが発生した場合
        if (session()->has('fatal_error')) {
            // 一時的な対応
            abort(403);
        }

        // セッションキー
        $search_key = 'warmup_setting_history_search';
        $client_code = config('const.CURRENT_CLIENT_CODE');
        $page_num_key = 'warmup_setting_history_page_num_' . $client_code;
        $sort_column_key = 'sort_column_warmup_setting_history_' . $client_code;
        $sort_order_key = 'sort_order_warmup_setting_history_' . $client_code;

        if (!session('deleted') && empty($request->change_client_code)) {
            // 初回アクセス時にセッションを削除
            $request->session()->forget($search_key);
            $request->session()->forget($page_num_key);
            $request->session()->forget($sort_column_key);
            $request->session()->forget($sort_order_key);
        }

        // セッションからデータを取得
        $session = $request->session()->get($search_key);
        if (!empty($session)) {
            $search_form_close_flag = true;
            $client_id = $session['client_id'];
            $status = $session['status'];
            $local_part = $session['local_part'];
            $from_domain = $session['from_domain'];
            $address_group_name = $session['address_group_name'];
            $mail_content_group_name = $session['mail_content_group_name'];
            $schedule_group_name = $session['schedule_group_name'];
            $ins_date = $session['ins_date'];
            $start_date = $session['start_date'];
        }

        // ソート条件
        $sort_column_id = $request->session()->get($sort_column_key, config('const.warmup_history.WARMUP_HISTORY_DATA_VIEW_ITEM_SORT.id'));
        $sort_column_name = array_search($sort_column_id, config('const.warmup_history.WARMUP_HISTORY_DATA_VIEW_ITEM_SORT'));
        $sort_order = $request->session()->get($sort_order_key, 'desc');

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


        return view('warmup_setting_history.index', compact(
            'client_id',
            'status',
            'local_part',
            'from_domain',
            'address_group_name',
            'mail_content_group_name',
            'schedule_group_name',
            'ins_date',
            'start_date',
            'opt_mail_client_list',
            'status_list',
            'item_address_group',
            'item_mail_group',
            'item_schedule_group',
            'search_form_close_flag'
        ));
    }

    /**
     * DataTable用：Ajaxでデータを取得
     * 画面内の検索・表示件数・ソートの変更に対応
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function data(Request $request)
    {
        if (session()->has('fatal_error') || !$request->ajax()) {
            return response()->json([]);
        }

        $sort_column_id = config('const.warmup_history.WARMUP_HISTORY_DATA_VIEW_ITEM_SORT.ins_date'); // デフォルト：ソート対象のカラム
        $sort_column_name = 'ins_date'; // デフォルト：ソート対象のカラム
        $sort_order = 'desc'; // デフォルト：降順

        // DataTablesパラメータを取得
        $draw = $request->input('draw', 1);
        $order = $request->input('order', []);
        $order = $order[0] ?? []; //整形
        $page = (int)$request->input('page', 1); // start/lengthから計算されたページ番号

        /**
         * 検索フォームの条件
         */
        $where_param = [];
        $where_param['client_id'] = $request->input('client_id', '');
        $where_param['status'] = $request->input('status', '');
        $where_param['local_part'] = $request->input('local_part', '');
        $where_param['from_domain'] = $request->input('from_domain', '');
        $where_param['address_group_name'] = $request->input('address_group_name', '');
        $where_param['mail_content_group_name'] = $request->input('mail_content_group_name', '');
        $where_param['schedule_group_name'] = $request->input('schedule_group_name', '');

        // 登録日時の処理
        $ins_date = $request->input('ins_date', []);
        $ins_date['from'] = $ins_date['from'] ?? '';
        $ins_date['to'] = $ins_date['to'] ?? '';

        if (!empty($ins_date['from'])) {
            $ins_date['from'] = Carbon::parse($ins_date['from'])->format('Y-m-d H:i:00');
        }
        if (!empty($ins_date['to'])) {
            $ins_date['to'] = Carbon::parse($ins_date['to'])->format('Y-m-d H:i:59');
        }
        $where_param['ins_date'] = $ins_date;

        // 開始日時の処理
        $start_date = $request->input('start_date', []);
        $start_date['from'] = $start_date['from'] ?? '';
        $start_date['to'] = $start_date['to'] ?? '';

        if (!empty($start_date['from'])) {
            $start_date['from'] = Carbon::parse($start_date['from'])->format('Y-m-d H:i:00');
        }
        if (!empty($start_date['to'])) {
            $start_date['to'] = Carbon::parse($start_date['to'])->format('Y-m-d H:i:59');
        }
        $where_param['start_date'] = $start_date;

        /**
         * ソート条件
         * sort_column_id：DataTablesの仕様上、カラムを整数で管理するためのID(orderオプション)
         * sort_column_name：検索用にjsで追加したカラム名
         * sort_order：desc or asc
         */
        $where_param['sort_column'] = $request->input('sort_column', $sort_column_name); // 検索はカラム名で管理
        $where_param['sort_order'] = $request->input('sort_order', $sort_order);

        /**
         * 表示件数
         */
        $display_count = $request->input('length', config('const.DISPLAY_RESULT_COUNT.1')); // デフォルト100件

        /**
         * セッションに保存
         */
        $client_code = config('const.CURRENT_CLIENT_CODE');
        $search_key = 'warmup_setting_history_search';
        $page_num_key = 'warmup_setting_history_page_num_' . $client_code;
        $sort_column_key = 'sort_column_warmup_setting_history_' . $client_code;
        $sort_order_key = 'sort_order_warmup_setting_history_' . $client_code;
        $display_count_key = 'warmup_setting_history_display_count_' . $client_code;

        // sort_columnはDataTableの仕様上、整数で管理する
        session()->put($sort_column_key, (int)($order['column'] ?? $sort_column_id));
        session()->put($sort_order_key, $order['dir'] ?? $sort_order);

        session()->put($search_key, [
            'client_id' => $where_param['client_id'],
            'status' => $where_param['status'],
            'local_part' => $where_param['local_part'],
            'from_domain' => $where_param['from_domain'],
            'address_group_name' => $where_param['address_group_name'],
            'mail_content_group_name' => $where_param['mail_content_group_name'],
            'schedule_group_name' => $where_param['schedule_group_name'],
            'ins_date' => $where_param['ins_date'],
            'start_date' => $where_param['start_date'],
        ]);

        session()->put($display_count_key, $display_count);
        session()->put($page_num_key, $page);

        /**
         * データ取得
         */
        // 完了予定日でのソート指定時は全データを取得してPHP側でソート
        $is_end_date_sort = $where_param['sort_column'] === 'end_date';

        if ($is_end_date_sort) {
            // 完了予定日でソートする場合は全データを取得
            $temp_param = $where_param;
            $temp_param['sort_column'] = 'ins_date'; // 一時的にデフォルトソートを設定
            $temp_param['sort_order'] = 'desc';

            $all_data = $this->D_WarmupSetting_repository->getWarmupSettingDataBySearchFormForDataTable(
                0, // 全件取得
                $temp_param
            );

            // 全データからフォーマット済みデータを作成
            $formatted_data = [];
            foreach ($all_data as $data) {
                // データ整形処理（完了予定日を計算）
                $item = $this->formatWarmupSettingData($data);
                // ソート用キーを追加
                $item['end_date_sort'] = $item['end_date'] ?: '9999-12-31'; // 空の場合は最後尾にソート
                $formatted_data[] = $item;
            }

            // 完了予定日でソート
            $is_desc = $where_param['sort_order'] === 'desc';
            usort($formatted_data, function ($a, $b) use ($is_desc) {
                $comparison = strcmp($a['end_date_sort'], $b['end_date_sort']);
                return $is_desc ? -$comparison : $comparison;
            });

            // end_date_sortキーを削除
            foreach ($formatted_data as &$item) {
                unset($item['end_date_sort']);
            }

            // ページネーション処理
            $total = count($formatted_data);
            $offset = ($page - 1) * $display_count;
            $current_page_data = array_slice($formatted_data, $offset, $display_count);
            $last_page = ceil($total / $display_count);

            return response()->json([
                'draw' => intval($draw),
                'recordsTotal' => $total,
                'recordsFiltered' => $total,
                'data' => $current_page_data,
                'current_page' => $page,
                'last_page' => $last_page,
            ]);
        } else {
            // 通常のソート（データベースのクエリでソート）
            $warmup_setting_data = $this->D_WarmupSetting_repository->getWarmupSettingDataBySearchFormForDataTable(
                $display_count,
                $where_param,
                $page
            );

            // データ整形
            $formatted_data = [];
            foreach ($warmup_setting_data as $data) {
                $formatted_data[] = $this->formatWarmupSettingData($data);
            }

            // DataTablesのサーバーサイド処理が期待するJSON形式で返す
            return response()->json([
                'draw' => intval($draw),
                'recordsTotal' => $warmup_setting_data->total(),
                'recordsFiltered' => $warmup_setting_data->total(),
                'data' => $formatted_data,
                'current_page' => $warmup_setting_data->currentPage(),
                'last_page' => $warmup_setting_data->lastPage(),
            ]);
        }
    }

    /**
     * ウォームアップ設定データを表示用に整形する
     *
     * @param object $data ウォームアップ設定データ
     * @return array 整形済みデータ
     */
    private function formatWarmupSettingData($data)
    {
        // 登録日のフォーマット調整
        $formatted_ins_date = '';
        if (!empty($data->ins_date)) {
            $formatted_ins_date = Carbon::parse($data->ins_date)->format('Y-m-d H:i');
        }

        // 開始日のフォーマット調整
        $formatted_start_date = '';
        if (!empty($data->start_date)) {
            $formatted_start_date = Carbon::parse($data->start_date)->format('Y-m-d');
        }

        // 完了予定日の算出
        $end_date = '';
        if (!empty($data->start_date) && !empty($data->schedule_group_id)) {
            // スケジュールグループの詳細データから最大dayを取得
            $schedule_group = $this->M_WarmupScheduleGroup_repository->getByIdAll($data->schedule_group_id);
            if ($schedule_group && $schedule_group->scheduleDetails) {
                $max_day = $schedule_group->scheduleDetails->max('day');
                if ($max_day) {
                    $end_date = Carbon::parse($data->start_date)->addDays($max_day - 1)->format('Y-m-d');
                }
            }
        }

        // ステータス表示
        $status_display = config('const.warmup_history.WARMUP_STATUS')[$data->status] ?? '';

        // 顧客名の取得
        $client_name = '';
        if ($data->client) {
            $client_name = $data->client->client_name ?? '';
        }

        // グループ名の表示（モーダル付き、削除済み・更新済み表示含む）
        $address_group_display = $this->formatGroupDisplay(
            $data->addressGroup,
            $data->address_group_id,
            'warmup_address_group/modal'
        );

        $mail_content_group_display = $this->formatGroupDisplay(
            $data->mailContentGroup,
            $data->mail_content_group_id,
            'warmup_mail_group/modal'
        );

        $schedule_group_display = $this->formatGroupDisplay(
            $data->scheduleGroup,
            $data->schedule_group_id,
            'warmup_schedule_group/modal'
        );

        // アクションボタン生成
        $action = '';
        $action .= '<div class="d-flex justify-content-center align-items-center">'; // ボタンを中央寄せ
        $action .= '<button class="btn bg-gradient-dark btn-sm mx-1 reset_button" data-id="' . $data->id . '">再セット</button>'; // 再セットボタン

        $start_status = array_search('開始前', config('const.warmup_history.WARMUP_STATUS'));
        $running_status = array_search('実施中', config('const.warmup_history.WARMUP_STATUS'));

        // 開始前・実施中の場合は中止ボタンを表示
        if ((int)$data->status === $start_status || (int)$data->status === $running_status) {
            $action .= '<a href="' . route('warmup_setting_history.stop', ['id' => $data->id]) . '" class="btn bg-gradient-danger btn-sm mx-1 stop_button" data-id="' . $data->id . '">中止</a>';
        } else {
            $action .= '<button class="btn bg-gradient-danger btn-sm mx-1" disabled>中止</button>';
        }
        $action .= '</div>';

        return [
            'id' => $data->id ?? '',
            'client_name' => $client_name,
            'status' => $status_display,
            'local_part' => $data->local_part ?? '',
            'from_domain' => $data->from_domain ?? '',
            'address_group_name' => $address_group_display,
            'mail_content_group_name' => $mail_content_group_display,
            'schedule_group_name' => $schedule_group_display,
            'ins_date' => $formatted_ins_date,
            'start_date' => $formatted_start_date,
            'end_date' => $end_date,
            'action' => $action,
        ];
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

            return $this->redirectWithTabId('warmup_setting_history.index', [])
                ->with('deleted', true)
                ->with('message', 'ウォームアップを中止しました');
        } catch (\Exception $e) {
            return $this->redirectWithTabId('warmup_setting_history.index', [])
                ->with('deleted', true)
                ->withErrors(['errors' => '中止に失敗しました。']);
        }
    }

    /**
     * 再セットボタン押下時の処理（Ajax専用）
     *
     * 選択された行のグループ設定が有効かチェックし、問題なければリダイレクトURLを返す
     *
     * @param Request $request
     * @param int $id 再セット対象ID
     * @return \Illuminate\Http\JsonResponse
     */
    public function reset(Request $request, $id)
    {
        try {
            // レコード取得
            $record = $this->D_WarmupSetting_repository->getById($id);

            if (!$record) {
                return response()->json([
                    'success' => false,
                    'message' => '対象のウォームアップ設定が見つかりません'
                ]);
            }

            // 各グループの取得と検証
            $address_group = $this->M_WarmupAddressGroup_repository->getByIdAll($record->address_group_id);
            $mail_content_group = $this->M_WarmupMailContentGroup_repository->getByIdAll($record->mail_content_group_id);
            $schedule_group = $this->M_WarmupScheduleGroup_repository->getByIdAll($record->schedule_group_id);

            // グループの存在チェック
            if (!$address_group || !$mail_content_group || !$schedule_group) {
                return response()->json([
                    'success' => false,
                    'message' => '関連するグループが見つかりません。'
                ]);
            }

            // 削除済み・更新済みチェック
            if ($address_group->is_deleted || $mail_content_group->is_deleted || $schedule_group->is_deleted) {
                return response()->json([
                    'success' => false,
                    'message' => '再セット：削除されたグループが含まれています。'
                ]);
            }
            if ($address_group->is_updated || $mail_content_group->is_updated || $schedule_group->is_updated) {
                return response()->json([
                    'success' => false,
                    'message' => '再セット：更新されたグループが含まれています。'
                ]);
            }

            // チェック成功 - リダイレクトURLを返す
            return response()->json([
                'success' => true,
                'redirect_url' => route('warmup_setting.index', [
                    'address_group_id' => $record->address_group_id,
                    'mail_content_group_id' => $record->mail_content_group_id,
                    'schedule_group_id' => $record->schedule_group_id,
                ])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'エラーが発生しました。'
            ]);
        }
    }

    /**
     * グループ情報をモーダル付きHTMLとして整形する
     *
     * @param object|null $group_data グループオブジェクト
     * @param int|null $group_id グループID
     * @param string $modal_path モーダル表示用のパス
     * @return string 整形されたHTML
     */
    private function formatGroupDisplay($group_data, $group_id, $modal_path)
    {
        if (!$group_data) {
            return '';
        }

        $group_name = $group_data->group_name ?? '';
        if (empty($group_name)) {
            return '';
        }

        // モーダル付きグループ名を作成
        $display = '<a href="#" onclick="getDetail(\'' . $modal_path . '/' . $group_id . '\')">';
        $display .= '<span class="h6">' . htmlspecialchars($group_name);

        // ステータス表示を追加
        if ($group_data->is_deleted) {
            $display .= '(削除済み)';
        } elseif ($group_data->is_updated) {
            $display .= '(更新済み)';
        }

        $display .= '</span></a>';

        return $display;
    }
}
