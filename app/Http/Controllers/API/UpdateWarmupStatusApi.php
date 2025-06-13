<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\iPAX_Client_Manage\D_WarmupSetting;
use App\Repositories\iPAX_Client_Manage\Warmup\D_WarmupSettingRepositoryInterface;

/**
 * ウォームアップ設定ステータス更新を処理するAPIクラス
 *
 * @category Controllers
 * @package  App\Http\Controllers\API
 */
class UpdateWarmupStatusApi extends Controller
{
    protected $D_WarmupSetting_repository;

    public function __construct(
        D_WarmupSettingRepositoryInterface $D_WarmupSetting_repository
    ) {
        $this->D_WarmupSetting_repository = $D_WarmupSetting_repository;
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
            // バリデーション
            $validator = Validator::make(
                $request->all(),
                [
                    'warmup_mongo_ids'   => 'required|array',
                    'warmup_mongo_ids.*' => 'required|string',
                    'update_data'        => 'required|array',
                ]
            );

            if ($validator->fails()) {
                return $this->_resConversionJson(
                    [
                        'result'  => false,
                        'message' => 'バリデーションエラー: ' . implode(', ', $validator->errors()->all())
                    ],
                    400
                );
            }

            // リクエストデータ取得
            $mongo_ids     = $request->warmup_mongo_ids;
            $update_data   = $request->update_data;
            $failed_ids    = [];
            $updated_count = 0;

            // 既存の MongoDB ID を取得
            $existing_ids = D_WarmupSetting::whereIn('warmup_mongo_id', $mongo_ids)
                ->pluck('warmup_mongo_id')
                ->toArray();

            // 存在しない ID を failed_ids へ
            foreach (array_diff($mongo_ids, $existing_ids) as $id) {
                $failed_ids[] = ['id' => $id, 'reason' => 'ウォームアップ設定が見つかりません'];
            }

            // 一括更新
            if (! empty($existing_ids)) {
                try {
                    DB::beginTransaction();
                    $updated_count = $this->D_WarmupSetting_repository
                        ->updateByMongoIds($existing_ids, $update_data);
                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                    return $this->_resConversionJson(
                        [
                            'result'  => false,
                            'message' => '更新中にエラーが発生しました: ' . $e->getMessage(),
                        ],
                        500
                    );
                }
            }

            // 結果返却
            $result = [
                'result'        => true,
                'message'       => "更新処理が完了しました。成功: {$updated_count}件, 失敗: " . count($failed_ids) . "件",
                'updated_count' => $updated_count,
                'failed_ids'    => $failed_ids,
            ];

            return $this->_resConversionJson($result, 200);
        } catch (\Exception $e) {
            return $this->_resConversionJson(
                [
                    'result'  => false,
                    'message' => 'エラーが発生しました: ' . $e->getMessage()
                ],
                500
            );
        }
    }

    /**
     * レスポンス変換
     *
     * @param array $result レスポンスデータ
     * @param int   $statusCode HTTPステータスコード
     *
     * @return \Illuminate\Http\JsonResponse
     */
    private function _resConversionJson(array $result, int $statusCode = 200)
    {
        if ($statusCode < 100 || $statusCode >= 600) {
            $statusCode = 500;
        }
        return \response()->json(
            $result,
            $statusCode,
            ['Content-Type' => 'application/json'],
            JSON_UNESCAPED_SLASHES
        );
    }
}
