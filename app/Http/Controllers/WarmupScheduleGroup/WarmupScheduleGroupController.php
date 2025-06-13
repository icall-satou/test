<?php

namespace App\Http\Controllers\WarmupScheduleGroup;

use App\Http\Controllers\Controller;
use App\Http\Requests\WarmupScheduleGroup\ScheduleGroupRequest;
use App\Http\Requests\WarmupScheduleGroup\DeleteScheduleGroupRequest;
use App\Repositories\iPAX_Client_Manage\Warmup\M_WarmupScheduleGroupRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Warmup\D_WarmupScheduleDetailRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Warmup\D_WarmupSettingRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * スケジュールグループ管理コントローラー
 */
class WarmupScheduleGroupController extends Controller
{
    protected $scheduleGroupRepository;
    protected $detailRepository;
    protected $warmupSettingRepository;

    public function __construct(
        M_WarmupScheduleGroupRepositoryInterface $scheduleGroupRepository,
        D_WarmupScheduleDetailRepositoryInterface $detailRepository,
        D_WarmupSettingRepositoryInterface $warmupSettingRepository
    ) {
        $this->scheduleGroupRepository = $scheduleGroupRepository;
        $this->detailRepository = $detailRepository;
        $this->warmupSettingRepository = $warmupSettingRepository;
    }

    /**
     * 一覧表示（編集画面を兼ねる）
     */
    public function index(Request $request)
    {
        $group_name = '';
        $id = $request->id;
        $op_name = '登録';
        $route_name = route('warmup_schedule_group.store');

        // 新規作成時は1行目に空の時間入力を1つ表示
        if (empty($id)) {
            $schedule_group_data = [
                [
                    'id'             => null,
                    'schedule_times' => [''],
                    'wait_time'      => '',
                    'send_limit'     => '',
                    'hourly_limit'   => '',
                ],
            ];
        } else {
            // 編集用: グループ情報取得
            $edit_target = $this->scheduleGroupRepository->getById($id);
            if (empty($edit_target)) {
                return redirect()->route('warmup_schedule_group.index')
                    ->withErrors(['errors' => '編集対象のデータが見つかりません。']);
            }
            $group_name = $edit_target->group_name;
            $op_name = '更新';
            $route_name = route('warmup_schedule_group.update', ['id' => $id]);

            // 編集時: 既存のスケジュール詳細をビュー用データにセット
            $schedule_group_data = [];
            $detail_list = $this->detailRepository->getByScheduleId($id);
            foreach ($detail_list as $detail) {
                // 配信開始時間を配列に変換し、空でも入力欄を表示
                $times_arr = array_filter(explode(',', $detail->times), fn($t) => trim($t) !== '');
                if (empty($times_arr)) {
                    $times_arr = [''];
                }
                // 存在するdetail_idを含める
                $schedule_group_data[] = [
                    'id'             => $detail->id,
                    'schedule_times' => $times_arr,
                    'wait_time'      => $detail->wait_time,
                    'send_limit'     => $detail->send_limit,
                    'hourly_limit'   => $detail->hourly_limit,
                ];
            }
        }

        $schedule_group_list = $this->scheduleGroupRepository->getAll();

        return view('warmup_schedule_group.index', compact(
            'group_name',
            'schedule_group_data',
            'schedule_group_list',
            'id',
            'op_name',
            'route_name'
        ));
    }

    /**
     * 登録処理
     */
    public function store(ScheduleGroupRequest $request)
    {
        try {
            DB::beginTransaction();

            $data = [
                'group_name' => $request->group_name, // 挿入日や更新済みフラグ等ははデフォルト値を設定するため省略
            ];
            $group = $this->scheduleGroupRepository->store($data);

            // スケジュール詳細を登録
            $times = $request->times;
            $wait_time = $request->wait_time;
            $send_limit = $request->send_limit;
            $hourly_limit = $request->hourly_limit;

            // wait_time のキーで日数を取得（times以外ならどれも同じ）
            foreach ($wait_time as $day => $data) {
                // 各日のtimesをカンマ区切りの文字列に変換
                $filtered_times = array_values(array_filter($times[$day], function ($value) {
                    // 空文字は除外
                    return trim($value) !== '';
                }));
                // 追加: HH:MM 形式の時刻を昇順にソート
                sort($filtered_times);
                $times_str = implode(',', $filtered_times);

                $schedule_detail = [
                    'schedule_group_id' => $group->id,
                    'day' => $day + 1, // 1日目から始まるように+1
                    'times' => $times_str, // 12:00,13:00,14:00
                    'wait_time' => $wait_time[$day] ?? 0, // 送信処理の待機時間
                    'send_limit' => $send_limit[$day] ?? 0, // 1送信処理の通数
                    'hourly_limit' => $hourly_limit[$day] ?? 0 // 時間ごとの送信上限
                ];

                $this->detailRepository->store($schedule_detail);
            }

            DB::commit();

            return redirect()->route('warmup_schedule_group.index')
                ->with('message', $request->group_name . ' を登録しました。');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('warmup_schedule_group.index')
                ->withErrors(['errors' => '登録に失敗しました。']);
        }
    }

    /**
     * モーダル表示
     */
    public function modal(Request $request)
    {
        $group = $this->scheduleGroupRepository->getByIdAll($request->id);
        if (empty($group)) {
            return redirect()->route('warmup_schedule_group.index')
                ->withErrors(['errors' => 'データが見つかりません。']);
        }

        // スケジュール詳細を取得
        $schedule_details = $group->scheduleDetails;

        // ビュー用に計算済みデータを作成
        $schedule_details_data = [];
        foreach ($schedule_details as $detail) {
            $times_arr = [];
            $day_times = explode(',', $detail->times); // 時間の配列に変換
            foreach ($day_times as $day_time) {
                if (trim($day_time) !== '') {
                    $times_arr[] = $day_time;
                }
            }
            $total_count = count($times_arr) * ($detail->hourly_limit ?? 0); // 1日の合計予定配信数

            $schedule_details_data[] = [
                'day' => $detail->day,
                'times_arr' => $times_arr,
                'wait_time' => $detail->wait_time,
                'send_limit' => $detail->send_limit,
                'hourly_limit' => $detail->hourly_limit,
                'total_count' => $total_count,
            ];
        }

        return view('warmup_schedule_group.modal', compact(
            'group',
            'schedule_details_data'
        ));
    }

    /**
     * 更新処理
     */
    public function update(ScheduleGroupRequest $request)
    {
        try {
            DB::beginTransaction();

            $id = $request->id;
            $target = $this->scheduleGroupRepository->getById($id);
            if (empty($target)) {
                return redirect()->route('warmup_schedule_group.index');
            }

            // グループデータを更新
            $data = [
                'group_name' => $request->group_name,
            ];
            // グループ情報を更新 or 新規登録(D_WarmupSettingで使用中なら新規インサート)
            $group = $this->scheduleGroupRepository->upsertByWarmupSetting($id, $data);
            // 変更後のスケジュールグループIDを取得
            $target_id = $group->id;

            // detailの更新・新規登録と削除（フォームから減った行は削除）
            // 既存詳細一覧取得（新規データの場合は該当データなし）
            $old_details = $this->detailRepository->getByScheduleId($target_id);
            // 使用されている場合は空の配列
            $old_ids_or_empty = $old_details->pluck('id')->toArray();
            $used_flag = empty($old_ids_or_empty); // グループデータが使用中ならtrue

            // フォームからのIDリスト(空は除外)
            $form_ids = array_filter($request->input('detail_id', []));
            $times        = $request->times;
            $wait_time    = $request->wait_time;
            $send_limit   = $request->send_limit;
            $hourly_limit = $request->hourly_limit;

            foreach ($wait_time as $day => $value) {
                // 各日のtimesをカンマ区切りの文字列に変換
                $filtered_times = array_values(array_filter($times[$day], function ($value) {
                    // 空文字は除外
                    return trim($value) !== '';
                }));
                // 追加: HH:MM 形式の時刻を昇順にソート
                sort($filtered_times);
                $times_str = implode(',', $filtered_times);

                $detail_data = [
                    'schedule_group_id' => $target_id, // グループID(複製の場合は新規ID)
                    'day'               => $day + 1, // 1日目から始まるように+1
                    'times'             => $times_str, // 12:00,13:00,14:00
                    'wait_time'         => $wait_time[$day] ?? 0, // 送信処理の待機時間
                    'send_limit'        => $send_limit[$day] ?? 0, // 1送信処理の通数
                    'hourly_limit'      => $hourly_limit[$day] ?? 0, // 時間ごとの送信上限
                ];

                // グループデータが未使用で、更新対象のIDがあれば更新
                if (!$used_flag && !empty($form_ids[$day])) {
                    // 既存更新
                    $this->detailRepository->update($form_ids[$day], $detail_data);
                } else {
                    // 更新時に追加した場合$form_idsにはIDが含まれないため、新規登録
                    $this->detailRepository->store($detail_data);
                }
            }

            // 更新があった場合のみ、IDが変更された詳細を削除（使用中の場合はデータを残すためスキップ）
            if (!$used_flag) {
                // 第一引数 - 第二引数の配列 で、左辺に残った要素を削除する
                $to_delete = array_diff($old_ids_or_empty, $form_ids);
                $this->detailRepository->bulkDelete($to_delete);
            }

            DB::commit();

            return redirect()->route('warmup_schedule_group.index')
                ->with('message', $request->group_name . ' を更新しました。');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('warmup_schedule_group.index')
                ->withErrors(['errors' => '更新に失敗しました。']);
        }
    }

    /**
     * 削除処理
     */
    public function delete(DeleteScheduleGroupRequest $request)
    {
        try {
            DB::beginTransaction();

            $id = $request->id;
            $target = $this->scheduleGroupRepository->getById($id);
            if (empty($target)) {
                return redirect()->route('warmup_schedule_group.index')
                    ->withErrors(['errors' => '削除データが正しくありません。']);
            }

            // ウォームアップ設定で使用されているかチェック
            $in_use = $this->scheduleGroupRepository->isUsedInWarmupSetting($id);

            if ($in_use) {
                // 使用中の場合は論理削除のみ実施（データは残す）
                $this->scheduleGroupRepository->softDelete($id);
            } else {
                // 未使用の場合は物理削除
                // スケジュール詳細も関連削除
                $this->detailRepository->deleteByScheduleId($id);
                // グループを物理削除
                $this->scheduleGroupRepository->delete($id);
            }

            DB::commit();

            return redirect()->route('warmup_schedule_group.index')
                ->with('message', $target->group_name . ' を削除しました。');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('warmup_schedule_group.index')
                ->withErrors(['errors' => '削除に失敗しました。']);
        }
    }
}
