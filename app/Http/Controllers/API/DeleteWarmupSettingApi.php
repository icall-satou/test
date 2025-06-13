<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repositories\iPAX_Client_Manage\Warmup\D_WarmupSettingRepositoryInterface;
use App\Repositories\filter\WarmupSettingRepositoryInterface;
use App\Repositories\filter\WarmupQueueRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Warmup\M_WarmupAddressGroupRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Warmup\M_WarmupMailContentGroupRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Warmup\M_WarmupScheduleGroupRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Warmup\D_WarmupAddressRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Warmup\D_WarmupScheduleDetailRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use MongoDB\BSON\ObjectId;

/**
 * ウォームアップ設定の削除を処理するAPIクラス
 *
 * @category Controllers
 * @package  App\Http\Controllers\API
 * @author   開発者
 * @license  MIT License
 * @link     http://example.com
 */
class DeleteWarmupSettingApi extends Controller
{
    protected $D_WarmupSetting_repository;
    protected $WarmupSettingRepository;
    protected $WarmupQueueRepository;
    protected $M_WarmupAddressGroup_repository;
    protected $M_WarmupMailContentGroup_repository;
    protected $M_WarmupScheduleGroup_repository;
    protected $D_WarmupAddress_repository;
    protected $D_WarmupScheduleDetail_repository;

    public function __construct(
        D_WarmupSettingRepositoryInterface $D_WarmupSetting_repository,
        WarmupSettingRepositoryInterface $WarmupSettingRepository,
        WarmupQueueRepositoryInterface $WarmupQueueRepository,
        M_WarmupAddressGroupRepositoryInterface $M_WarmupAddressGroup_repository,
        M_WarmupMailContentGroupRepositoryInterface $M_WarmupMailContentGroup_repository,
        M_WarmupScheduleGroupRepositoryInterface $M_WarmupScheduleGroup_repository,
        D_WarmupAddressRepositoryInterface $D_WarmupAddress_repository,
        D_WarmupScheduleDetailRepositoryInterface $D_WarmupScheduleDetail_repository
    ) {
        $this->D_WarmupSetting_repository = $D_WarmupSetting_repository;
        $this->WarmupSettingRepository = $WarmupSettingRepository;
        $this->WarmupQueueRepository = $WarmupQueueRepository;
        $this->M_WarmupAddressGroup_repository = $M_WarmupAddressGroup_repository;
        $this->M_WarmupMailContentGroup_repository = $M_WarmupMailContentGroup_repository;
        $this->M_WarmupScheduleGroup_repository = $M_WarmupScheduleGroup_repository;
        $this->D_WarmupAddress_repository = $D_WarmupAddress_repository;
        $this->D_WarmupScheduleDetail_repository = $D_WarmupScheduleDetail_repository;
    }

    /**
     * API処理メイン
     *
     * @param Request $request APIリクエスト
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function main(Request $request)
    {
        try {
            // リクエストデータのバリデーション
            $validator = Validator::make(
                $request->all(),
                [
                    'sql_ids' => 'required|array',
                    'sql_ids.*' => 'required|integer'
                ]
            );

            if ($validator->fails()) {
                return $this->_resConversionJson(['result' => false, 'message' => "バリデーションエラー: " . implode(", ", $validator->errors()->all())], 400);
            }

            // 実行元IPアドレスを取得
            if (!isset($_SERVER['REMOTE_ADDR'])) {
                // IPアドレスを取得出来ない場合は処理終了
                return $this->_resConversionJson(['result' => false, 'message' => "リクエストエラー"], 400);
            }

            // 実行元IPから、顧客IDを取得
            $client_id = $this->_getClientId($_SERVER['REMOTE_ADDR']);
            if ($client_id === 0) {
                // どの顧客設定でも許可されていない場合は処理終了
                return $this->_resConversionJson(['result' => false, 'message' => "許可されていないIPからの実行"], 403);
            }

            $sql_ids = $request->sql_ids;
            $deleted_count = 0;
            $failed_ids = [];

            // 各IDに対して削除処理を実行
            foreach ($sql_ids as $sql_id) {
                try {
                    DB::beginTransaction();

                    // MySQLからD_WarmupSettingレコードを取得
                    $warmup_setting = $this->D_WarmupSetting_repository->getById($sql_id);

                    if (!$warmup_setting) {
                        $failed_ids[] = [
                            'id' => $sql_id,
                            'reason' => '指定されたIDのウォームアップ設定が見つかりません'
                        ];
                        DB::rollBack();
                        continue;
                    }

                    $client_code = $warmup_setting->client_code;
                    $mongo_id = $warmup_setting->warmup_mongo_id;

                    // MongoDBからウォームアップキューを削除
                    $this->WarmupQueueRepository->deleteWarmupQueue($client_id, $client_code, new ObjectId($mongo_id));

                    // MongoDBからウォームアップ設定を削除
                    $setting_result = $this->WarmupSettingRepository->deleteWarmupSetting($client_id, $client_code, $mongo_id);

                    // MySQLからD_WarmupSettingを削除
                    $this->D_WarmupSetting_repository->delete($sql_id);

                    DB::commit();
                    $deleted_count++;
                } catch (\Exception $e) {
                    DB::rollBack();
                    Log::error("ウォームアップ設定削除中にエラーが発生しました: ID={$sql_id}, " . $e->getMessage()); /////////////////////////////////////
                    $failed_ids[] = [
                        'id' => $sql_id,
                        'reason' => 'データ削除中にエラーが発生しました'
                    ];
                }
            }

            // 結果の返却
            $result = [
                'result' => true,
                'message' => "削除処理が完了しました。成功: {$deleted_count}件, 失敗: " . count($failed_ids) . "件",
                'deleted_count' => $deleted_count,
                'failed_ids' => $failed_ids
            ];

            // 不要になったグループデータを一括削除
            $this->_cleanupUnusedGroups();

            return $this->_resConversionJson($result, 200);
        } catch (\Exception $e) {
            Log::error($e);
            return $this->_resConversionJson(
                ['result' => false, 'message' => "エラーが発生しました: " . $e->getMessage()],
                500
            );
        }
    }

    /**
     * WAN IPから顧客IDを取得する
     *
     * @param  string $wan_ip   : WAN IP
     * @return int              : 顧客ID（0:見つからない場合）
     */
    private function _getClientId(string $wan_ip): int
    {
        foreach (config('database.connections') as $database_key => $database_value) {
            if (strpos($database_key, 'filter') === false) {
                // "database.connections.filterX" のみを対象にする
                continue;
            }

            // wan_ip が登録されている顧客IDを取得する
            foreach ($database_value as $key => $value) {
                if (!isset($value['wan_ip'])) {
                    // wan_ip が設定されていない場合はスキップ
                    continue;
                }
                if (is_array($value['wan_ip']) && in_array($wan_ip, $value['wan_ip'])) {
                    // wan_ip が配列の場合と文字列の場合を考慮
                    return (int) str_replace('filter', '', $database_key);
                } elseif ($value['wan_ip'] === $wan_ip) {
                    return (int) str_replace('filter', '', $database_key);
                }
            }
        }

        return 0;
    }

    /**
     * 使用されていないグループデータを削除する
     *
     * @return void
     */
    private function _cleanupUnusedGroups()
    {
        // 宛先アドレスグループの削除処理
        $address_groups = $this->M_WarmupAddressGroup_repository->getAllWithFlags();
        foreach ($address_groups as $group) {
            if ($group->is_updated === 1 || $group->is_deleted === 1) {
                if (!$this->M_WarmupAddressGroup_repository->isUsedInWarmupSetting($group->id)) {
                    try {
                        // トランザクション開始
                        DB::beginTransaction();

                        // 関連する宛先アドレスを削除
                        $this->D_WarmupAddress_repository->deleteByGroupId($group->id);
                        // グループを削除
                        $this->M_WarmupAddressGroup_repository->delete($group->id);

                        // コミット
                        DB::commit();
                    } catch (\Exception $e) {
                        // ロールバック
                        DB::rollBack();
                        Log::error("宛先アドレスグループ削除中にエラーが発生しました: ID={$group->id}, " . $e->getMessage());
                    }
                }
            }
        }

        // メール内容グループの削除処理
        $mail_content_groups = $this->M_WarmupMailContentGroup_repository->getAllWithFlags();
        foreach ($mail_content_groups as $group) {
            if ($group->is_updated === 1 || $group->is_deleted === 1) {
                if (!$this->M_WarmupMailContentGroup_repository->isUsedInWarmupSetting($group->id)) {
                    try {
                        // トランザクション開始
                        DB::beginTransaction();

                        // グループを削除
                        $this->M_WarmupMailContentGroup_repository->delete($group->id);

                        // コミット
                        DB::commit();
                    } catch (\Exception $e) {
                        // ロールバック
                        DB::rollBack();
                        Log::error("メール内容グループ削除中にエラーが発生しました: ID={$group->id}, " . $e->getMessage());
                    }
                }
            }
        }

        // スケジュールグループの削除処理
        $schedule_groups = $this->M_WarmupScheduleGroup_repository->getAllWithFlags();
        foreach ($schedule_groups as $group) {
            if ($group->is_updated === 1 || $group->is_deleted === 1) {
                if (!$this->M_WarmupScheduleGroup_repository->isUsedInWarmupSetting($group->id)) {
                    try {
                        // トランザクション開始
                        DB::beginTransaction();

                        // 関連するスケジュール詳細を削除
                        $this->D_WarmupScheduleDetail_repository->deleteByScheduleId($group->id);
                        // グループを削除
                        $this->M_WarmupScheduleGroup_repository->delete($group->id);

                        // コミット
                        DB::commit();
                        Log::info("スケジュールグループを削除しました: ID={$group->id}");
                    } catch (\Exception $e) {
                        // ロールバック
                        DB::rollBack();
                        Log::error("スケジュールグループ削除中にエラーが発生しました: ID={$group->id}, " . $e->getMessage());
                    }
                }
            }
        }
    }

    /**
     * レスポンスの変換
     *
     * @param array $result     レスポンスデータ
     * @param int   $statusCode ステータスコード
     *
     * @return \Illuminate\Http\JsonResponse
     */
    private function _resConversionJson(array $result, int $statusCode = 200)
    {
        if (empty($statusCode) || $statusCode < 100 || $statusCode >= 600) {
            $statusCode = 500;
        }
        return response()->json(
            $result,
            $statusCode,
            ['Content-Type' => 'application/json'],
            JSON_UNESCAPED_SLASHES
        );
    }
}
