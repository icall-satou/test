<?php
namespace App\Http\Controllers\API;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\D_ClientNotificationStatusRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Announcement\D_EmergencyAnnouncementRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class CheckOptNgWordApi extends Controller
{
    protected $M_Client_repository;
    protected $emergency_announcement_repository;
    protected $client_notification_status_repository;

    public function __construct(
        M_ClientRepositoryInterface $M_Client_repository
        , D_EmergencyAnnouncementRepositoryInterface $emergency_announcement_repository
        , D_ClientNotificationStatusRepositoryInterface $client_notification_status_repository
    )
    {
        $this->M_Client_repository = $M_Client_repository;
        $this->emergency_announcement_repository = $emergency_announcement_repository;
        $this->client_notification_status_repository = $client_notification_status_repository;
    }

    public function main(Request $request)
    {
        // 実行元IPアドレスを取得
        if (!isset($_SERVER['REMOTE_ADDR'])) {
            // IPアドレスを取得出来ない場合は処理終了
            return $this->resConversionJson(['result' => false, 'message' => "リクエストエラー"], 400);
        }

        // 実行元IPから、顧客IDを取得
        $client_id = $this->getClientId($_SERVER['REMOTE_ADDR']);
        if ($client_id === 0) {
            // どの顧客設定でも許可されていない場合は処理終了
            return $this->resConversionJson(['result' => false, 'message' => "許可されていないIPからの実行"], 403);
        }

        if (!$this->M_Client_repository->getClient($client_id)->opt_ng_word_check_flag) {
            // 通知フラグがOFFの場合、処理を終了する
            return $this->resConversionJson(['result' => false, "message" => "対象顧客ID{$client_id}：通知フラグがOFFです"], 200);
        }

        // 禁止ワードチェックの通知情報を取得
        if (!$this->client_notification_status_repository->isOptNgWordNotification($client_id)) {
            // 通知時間では無い場合、処理を終了する
            return $this->resConversionJson(['result' => false, "message" => "対象顧客ID{$client_id}：通知時間ではありません"], 200);
        }

        // 禁止ワードチェックの通知を行う
        $this->sendOptNgWordCheckNotice($client_id);

        // 通知日時を更新する
        $this->client_notification_status_repository->updateOptNgWordNotification($client_id);

        return $this->resConversionJson(['result' => true, "message" => "対象顧客ID{$client_id}：通知に成功しました"], 200);
    }

    /**
     * WAN IPから顧客IDを取得する
     *
     * @param  string $wan_ip   : WAN IP
     * @return int              : 顧客ID（0:見つからない場合）
     */
    private function getClientId(string $wan_ip):int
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
     * 禁止ワードチェック通知を行う
     *
     * @param  int  $client_id  : 顧客ID
     * @return void
     */
    private function sendOptNgWordCheckNotice(int $client_id):void
    {
        $update_data = [
            'client_id' => $client_id
            , 'emergency_message' => config('const.OPT_NG_WORD_CHECK_NOTICE_MESSAGE')
        ];

        $this->emergency_announcement_repository->store($update_data);
    }

    /**
     * レスポンスの変換
     *
     * @param  array    $result     : レスポンスデータ
     * @param  integer  $statusCode : ステータスコード
     * @return \Illuminate\Http\JsonResponse
     */
    private function resConversionJson(array $result, int $statusCode = 200)
    {
        if (empty($statusCode) || $statusCode < 100 || $statusCode >= 600) {
            $statusCode = 500;
        }
        return response()->json($result, $statusCode, ['Content-Type' => 'application/json'], JSON_UNESCAPED_SLASHES);
    }
}