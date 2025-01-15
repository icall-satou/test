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
        // リクエストパラメータのチェック
        if (!isset($request->client_id)) {
            // 処理終了
            return $this->resConversionJson(['result' => false, 'message' => "リクエストエラー"], 400);
        }

        // 顧客IDを取得
        $client_id = $request->client_id;

        // 許可IPからの実行かどうかをチェック
        if (!$this->checkAllowIp($client_id)) {
            // 処理終了
            return $this->resConversionJson(['result' => false, 'message' => "許可されていないIPからの実行"], 403);
        }

        // 禁止ワードチェックの通知情報を取得
        if (!$this->client_notification_status_repository->isOptNgWordNotification($client_id)) {
            // 通知フラグがOFF、又は通知時間では無い場合、処理を終了する
            return $this->resConversionJson(['result' => false, "message" => "通知OFF又は通知時間ではない"], 200);
        }

        // 禁止ワードチェックの通知を行う
        $this->sendOptNgWordCheckNotice($client_id);

        // 通知日時を更新する
        $this->client_notification_status_repository->updateOptNgWordNotification($client_id);

        return $this->resConversionJson(['result' => true], 200);
    }

    /**
     * 許可IPからの実行かどうかをチェック
     *
     * @param  string   $client_id      : 顧客ID
     * @return boolean                  : true:許可されている、false:許可されていない
     */
    private function checkAllowIp(string $client_id):bool
    {
        // 実行元IPアドレスを取得
        if (!isset($_SERVER['REMOTE_ADDR'])) {
            return false;
        }

        // 顧客IDから接続情報を取得
        $client_data = config('database.connections.filter' . $client_id);
        // データが存在市内場合は処理終了
        if (empty($client_data)) {
            return false;
        }

        // 許可IPであるかチェック
        foreach ($client_data as $value) {
            if (!is_array($value) || !isset($value["wan_ip"]) || empty($value["wan_ip"])) {
                // wan_ipが設定されていない場合は、次の顧客コードをチェック
                continue;
            }

            // wan_ipが配列でない場合、配列に変換
            $wan_ips = is_array($value["wan_ip"]) ? $value["wan_ip"] : [$value["wan_ip"]];

            // 登録済のIPアドレスの中に、実行元のIPアドレスがあれば許可
            if (in_array($_SERVER['REMOTE_ADDR'], $wan_ips)) {
                return true;
            }
        }

        return false;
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